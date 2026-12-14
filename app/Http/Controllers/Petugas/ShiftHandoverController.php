<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Museum;
use App\Models\QrScanLog;
use App\Models\SystemNotification;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ShiftHandoverController extends Controller
{
    /**
     * Tampilkan formulir dan ringkasan serah terima shift kerja petugas gate.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();
        $museum = $user->museum_id ? Museum::find($user->museum_id) : null;

        // Statistik pindaian petugas hari ini
        $totalScans = QrScanLog::where('scanned_by', $user->id)
            ->whereDate('scanned_at', $today)
            ->count();

        $successfulScans = QrScanLog::where('scanned_by', $user->id)
            ->whereDate('scanned_at', $today)
            ->where('status', 'success')
            ->count();

        $sumPax = (int) QrScanLog::where('scanned_by', $user->id)
            ->whereDate('scanned_at', $today)
            ->where('status', 'success')
            ->sum('scanned_pax');

        $totalPax = $sumPax > 0 ? $sumPax : $successfulScans;

        // Uang tunai fisik yang diterima di loket museum petugas hari ini
        $cashQuery = Transaction::where('payment_status', 'paid')
            ->whereDate('created_at', $today)
            ->whereIn('payment_method', ['cash', 'tunai', 'loket', 'manual']);

        if ($user->museum_id) {
            $cashQuery->where(function ($q) use ($user) {
                $q->where('scanned_by_user_id', $user->id)
                    ->orWhereHas('booking', function ($bq) use ($user) {
                        $bq->where('museum_id', $user->museum_id);
                    });
            });
        }

        $cashCollected = (int) $cashQuery->sum('total_amount');

        // Daftar rekan petugas staf gate di museum yang sama
        $colleagues = User::where('role', 'staff')
            ->where('museum_id', $user->museum_id)
            ->where('id', '!=', $user->id)
            ->orderBy('name')
            ->get();

        // Riwayat berita acara serah terima shift terkini
        $recentHandovers = SystemNotification::where('category', 'shift_handover')
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id);
                if ($user->museum_id) {
                    $q->orWhere('data->museum_id', $user->museum_id);
                }
            })
            ->latest()
            ->take(10)
            ->get();

        return view('petugas.shift-handover.index', compact(
            'user',
            'museum',
            'totalScans',
            'successfulScans',
            'totalPax',
            'cashCollected',
            'colleagues',
            'recentHandovers'
        ));
    }

    /**
     * Simpan berita acara serah terima shift kerja dan kirim notifikasi ke admin & petugas shift berikutnya.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $incomingRules = ['nullable', 'integer'];
        if ($user->museum_id) {
            $incomingRules[] = Rule::exists('users', 'id')
                ->where('role', 'staff')
                ->where('museum_id', $user->museum_id);
            $incomingRules[] = Rule::notIn([$user->id]);
        } else {
            $incomingRules[] = Rule::exists('users', 'id')->where('role', 'staff');
            $incomingRules[] = Rule::notIn([$user->id]);
        }

        $validated = $request->validate([
            'notes' => 'required|string|max:1000',
            'cash_counted' => 'required|numeric|min:0',
            'gate_condition' => 'required|in:normal,kendala,perlu_perhatian',
            'incoming_officer_id' => $incomingRules,
        ], [
            'notes.required' => 'Catatan operasional / kendala serah terima wajib diisi.',
            'cash_counted.required' => 'Fisik kas laci wajib dihitung dan dimasukkan.',
            'gate_condition.required' => 'Status kondisi fasilitas gate wajib dipilih.',
            'incoming_officer_id.exists' => 'Petugas pengganti harus merupakan staf aktif di museum yang sama.',
            'incoming_officer_id.not_in' => 'Anda tidak dapat memilih diri sendiri sebagai petugas pengganti.',
        ]);

        $today = Carbon::today()->toDateString();
        $sumPax = (int) QrScanLog::where('scanned_by', $user->id)
            ->whereDate('scanned_at', $today)
            ->where('status', 'success')
            ->sum('scanned_pax');

        $totalPax = $sumPax > 0 ? $sumPax : (int) QrScanLog::where('scanned_by', $user->id)
            ->whereDate('scanned_at', $today)
            ->where('status', 'success')
            ->count();

        $incomingOfficer = ! empty($validated['incoming_officer_id'])
            ? User::find($validated['incoming_officer_id'])
            : null;

        $handoverData = [
            'museum_id' => $user->museum_id,
            'museum_name' => $user->museum?->name ?? 'Museum Mitra',
            'outgoing_officer_id' => $user->id,
            'outgoing_officer_name' => $user->name,
            'incoming_officer_id' => $incomingOfficer?->id,
            'incoming_officer_name' => $incomingOfficer?->name ?? 'Petugas Shift Pengganti',
            'cash_counted' => (int) $validated['cash_counted'],
            'total_pax' => (int) $totalPax,
            'gate_condition' => $validated['gate_condition'],
            'notes' => $validated['notes'],
            'timestamp' => now()->toIso8601String(),
        ];

        // 1. Notifikasi ke Petugas Shift Pengganti (jika dipilih)
        if ($incomingOfficer) {
            SystemNotification::create([
                'user_id' => $incomingOfficer->id,
                'category' => 'shift_handover',
                'title' => "Serah Terima Shift Masuk dari {$user->name}",
                'message' => "Petugas {$user->name} telah menyerahkan tugas shift gate. Fisik kas laci tercatat Rp ".number_format($validated['cash_counted'], 0, ',', '.').". Catatan: {$validated['notes']}",
                'data' => $handoverData,
                'urgency' => $validated['gate_condition'] === 'kendala' ? 'warning' : 'info',
                'is_read' => false,
            ]);
        }

        // 2. Notifikasi ke Admin Museum penanggung jawab
        $adminUser = User::where('role', 'admin')
            ->where('museum_id', $user->museum_id)
            ->first();

        if ($adminUser) {
            SystemNotification::create([
                'user_id' => $adminUser->id,
                'category' => 'shift_handover',
                'title' => "Berita Acara Shift Gate: {$user->name}",
                'message' => "Serah terima shift loket/gate selesai. Total pax: {$totalPax}, Fisik kas: Rp ".number_format($validated['cash_counted'], 0, ',', '.').", Kondisi: {$validated['gate_condition']}.",
                'data' => $handoverData,
                'action_url' => route('admin.transactions.rekap'),
                'urgency' => $validated['gate_condition'] === 'kendala' ? 'warning' : 'info',
                'is_read' => false,
            ]);
        }

        // 3. Catatan arsip konfirmasi untuk petugas yang menyerahkan
        SystemNotification::create([
            'user_id' => $user->id,
            'category' => 'shift_handover',
            'title' => 'Serah Terima Shift Berhasil Disimpan',
            'message' => 'Berita acara serah terima tugas gate Anda telah dibukukan resmi pada pukul '.now()->format('H:i').' WIB.',
            'data' => $handoverData,
            'urgency' => 'info',
            'is_read' => true,
            'read_at' => now(),
        ]);

        return redirect()->route('petugas.shift-handover.index')
            ->with('success', 'Berita acara serah terima shift kerja berhasil dibukukan dan diteruskan ke sistem pengawas.');
    }
}
