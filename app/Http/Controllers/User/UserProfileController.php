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

class UserProfileController extends Controller
{
    public function index()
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

        // 4. Transaksi yang SUDAH DIBAYAR (riwayat kunjungan seperti sebelumnya)
        $transactions = Transaction::with([
            'booking.museum',
            'booking.review',   // tambahan
        ])
            ->whereHas('booking', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('payment_status', 'paid')
            ->latest()
            ->get();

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

        $totalTransactions = $transactions->count();

        $totalVisitors = $transactions->sum(function ($transaction) {
            return ($transaction->booking->adult_qty ?? 0) +
                ($transaction->booking->student_qty ?? 0) +
                ($transaction->booking->child_qty ?? 0);
        });

        $passportService = app(PassportBadgeService::class);
        $passportData = $passportService->getPassportData($user);

        return view('user.profile', compact(
            'user',
            'transactions',
            'pendingTransactions',
            'wishlists',
            'totalTransactions',
            'totalVisitors',
            'passportData'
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

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|min:6',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()
            ->route('user.profile')
            ->with('success', 'Profil berhasil diperbarui.')
            ->with('swal_success', 'Profil berhasil diperbarui.');
    }
}
