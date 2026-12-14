<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wishlist;
use App\Services\PassportBadgeService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Admin dan Petugas diarahkan ke dashboard & profil manajemen masing-masing
        if (in_array($user->role, ['super_admin', 'admin'])) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'staff') {
            return redirect()->route('petugas.dashboard');
        }

        // 1. Loop untuk mengecek apakah booking paid sudah lewat tanggal kunjungan atau jam operasional
        $paidTransactions = Transaction::with(['booking.museum'])
            ->whereHas('booking', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('payment_status', 'paid')
            ->whereNull('used_at')
            ->get();

        foreach ($paidTransactions as $transaction) {
            $booking = $transaction->booking;

            if ($booking) {
                $closingTime = $booking->museum->closing_time ?? '23:59:59';
                $closingDateTime = Carbon::parse($booking->visit_date.' '.$closingTime);

                if (now()->greaterThan($closingDateTime)) {
                    $booking->update(['status' => 'expired']);
                } elseif ($booking->status === 'pending') {
                    $booking->update(['status' => 'active']);
                }
            }
        }

        // 3. Auto-gagalkan transaksi PENDING yang sudah lewat batas waktu bayar (expired_at),
        // supaya tidak nyangkut selamanya di daftar "Menunggu Pembayaran" kalau user
        // menutup aplikasi sebelum bayar dan tidak pernah buka lagi halaman show3.
        Transaction::whereHas('booking', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->where('payment_status', 'pending')
            ->whereNotNull('expired_at')
            ->where('expired_at', '<', now())
            ->update(['payment_status' => 'failed']);

        // 4. Transaksi yang SUDAH DIBAYAR (dengan filter status & paginasi)
        $statusFilter = $request->query('status', 'semua');

        $allPaidForStats = Transaction::with('booking')
            ->whereHas('booking', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('payment_status', 'paid')
            ->get();

        $totalTransactions = $allPaidForStats->count();

        $totalVisitors = $allPaidForStats->sum(function ($transaction) {
            $booking = $transaction->booking;
            if (! $booking) {
                return 0;
            }

            $pax = (int) ($booking->jumlah_anggota ?? 0);
            if ($pax > 0) {
                return $pax;
            }

            $sumQty = (int) (($booking->adult_qty ?? 0) + ($booking->student_qty ?? 0) + ($booking->child_qty ?? 0));

            return $sumQty > 0 ? $sumQty : 1;
        });

        $transactionsQuery = Transaction::with([
            'booking.museum',
            'booking.review',
        ])
            ->whereHas('booking', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('payment_status', 'paid');

        if ($statusFilter === 'aktif') {
            $transactionsQuery->whereNull('used_at')
                ->whereHas('booking', fn ($q) => $q->whereNotIn('status', ['cancelled', 'expired']));
        } elseif ($statusFilter === 'dipakai') {
            $transactionsQuery->whereNotNull('used_at');
        } elseif ($statusFilter === 'expired') {
            $transactionsQuery->whereNull('used_at')
                ->whereHas('booking', fn ($q) => $q->where('status', 'expired'));
        } elseif ($statusFilter === 'cancelled') {
            $transactionsQuery->whereHas('booking', fn ($q) => $q->where('status', 'cancelled'));
        }

        $transactions = $transactionsQuery
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // 5. Transaksi yang MASIH PENDING (belum dibayar, masih dalam batas waktu),
        // supaya user yang ke-close aplikasinya bisa balik lagi lanjutkan pembayaran.
        $pendingTransactions = Transaction::with(['booking.museum'])
            ->whereHas('booking', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('payment_status', 'pending')
            ->latest()
            ->get();

        $wishlists = Wishlist::with('museum')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $passportService = app(PassportBadgeService::class);
        $passportData = $passportService->getPassportData($user);

        return view('user.profile', compact(
            'user',
            'transactions',
            'pendingTransactions',
            'wishlists',
            'totalTransactions',
            'totalVisitors',
            'passportData',
            'statusFilter'
        ));
    }

    public function edit()
    {
        $user = Auth::user();

        if (in_array($user->role, ['super_admin', 'admin'])) {
            return redirect()->route('admin.profile.edit');
        }

        if ($user->role === 'staff') {
            return redirect()->route('petugas.profil.edit');
        }

        return view('user.profile-edit', compact('user'));
    }

    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,'.$user->id],
        ];

        if ($request->filled('password')) {
            $rules['current_password'] = ['required', 'current_password'];
            $rules['password'] = ['required', 'confirmed', Password::min(8)->letters()->numbers()];
        }

        $request->validate($rules, [
            'current_password.required' => 'Kata sandi saat ini wajib diisi untuk mengganti kata sandi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sesuai.',
        ]);

        $emailChanged = strtolower($request->email) !== strtolower($user->email);

        $user->name = strip_tags($request->name);
        $user->email = strtolower($request->email);

        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        if ($emailChanged) {
            try {
                $user->sendEmailVerificationNotification();
            } catch (\Throwable $e) {
                \Log::warning('Gagal mengirim email verifikasi setelah ubah email: '.$e->getMessage());
            }
        }

        return redirect()
            ->route('user.profile')
            ->with('success', 'Profil berhasil diperbarui.')
            ->with('swal_success', 'Profil berhasil diperbarui.');
    }

    public function destroy(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if (! $user->isVisitor()) {
            return redirect()
                ->route('user.profile')
                ->with('error', 'Penghapusan akun mandiri hanya tersedia untuk akun pengunjung.');
        }

        if ($user->google_id) {
            $request->validate([
                'confirm_text' => ['required', 'in:HAPUS'],
            ], [
                'confirm_text.required' => 'Ketik HAPUS untuk mengonfirmasi penghapusan akun.',
                'confirm_text.in' => 'Ketik HAPUS dengan huruf kapital untuk melanjutkan.',
            ]);
        } else {
            $request->validate([
                'delete_password' => ['required', 'current_password'],
            ], [
                'delete_password.required' => 'Masukkan kata sandi Anda untuk menghapus akun.',
                'delete_password.current_password' => 'Kata sandi yang Anda masukkan tidak sesuai.',
            ]);
        }

        Auth::logout();

        DB::transaction(function () use ($user) {
            $user->wishlists()->delete();
            $user->delete();
        });

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('user.home')
            ->with('success', 'Akun Anda telah berhasil dihapus secara permanen.');
    }
}
