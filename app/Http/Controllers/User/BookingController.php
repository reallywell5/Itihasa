<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Museum;
use App\Models\Payment;
use App\Models\Promo;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function create(Museum $museum)
    {
        $museum->load('tickets');

        return view('user.booking', compact('museum'));
    }

    public function store(Request $request, Museum $museum)
    {
        $museum->load('tickets');

        // Bangun rules validasi dinamis untuk tiap kategori tiket museum ini
        $ticketRules = [];
        foreach ($museum->tickets as $ticket) {
            $ticketRules['ticket_'.$ticket->id] = 'nullable|integer|min:0';
        }

        $request->validate(array_merge([
            'visit_date' => 'required|date|after_or_equal:today',
            'time_slot' => 'nullable|string|max:50',
            'nama_penanggung_jawab' => 'required|string|max:255',
            'jumlah_anggota' => 'required|integer|min:1',
            'kota_asal' => 'required|string|max:255',
            'no_hp' => ['required', 'string', 'regex:/^(?:\+62[0-9]{9,12}|62[0-9]{9,12}|0[0-9]{9,12})$/'],
        ], $ticketRules), [
            'visit_date.required' => 'Tanggal kunjungan wajib diisi.',
            'visit_date.after_or_equal' => 'Tanggal kunjungan tidak boleh sebelum hari ini.',
            'nama_penanggung_jawab.required' => 'Nama penanggung jawab wajib diisi.',
            'jumlah_anggota.required' => 'Jumlah anggota wajib diisi.',
            'jumlah_anggota.min' => 'Jumlah anggota minimal 1 orang.',
            'kota_asal.required' => 'Kota/Negara asal wajib diisi.',
            'no_hp.required' => 'Nomor WhatsApp / HP wajib diisi.',
            'no_hp.regex' => 'Jumlah digit nomor WhatsApp tidak sesuai (umumnya 10–13 digit untuk awalan 08xx atau 11–14 digit untuk awalan 62).',
        ]);

        // Cek status operasional museum (Fitur C Super Admin)
        if (! $museum->isActive()) {
            $statusText = $museum->isUnderRenovation()
                ? "Museum \"{$museum->name}\" saat ini sedang dalam masa renovasi / tutup sementara. Pemesanan tiket tidak dapat diproses."
                : "Museum \"{$museum->name}\" saat ini sedang tidak beroperasi. Pemesanan tiket ditangguhkan.";

            return $this->backWithError($statusText);
        }

        $isRombongan = (int) $request->jumlah_anggota >= 6;

        if ($museum->isClosedOnDate($request->visit_date)) {
            return $this->backWithError("Museum \"{$museum->name}\" tutup pada tanggal {$request->visit_date}. Silakan pilih tanggal kunjungan lain.");
        }

        if ($request->visit_date === now()->toDateString()) {
            $bounds = $museum->operatingBoundsForDate($request->visit_date);

            // Blokir hanya jika waktu saat ini sudah melewati jam tutup operasional museum hari ini
            if ($bounds && now()->format('H:i') > $bounds['close']) {
                return $this->backWithError("Museum \"{$museum->name}\" sudah selesai beroperasi untuk hari ini (jam operasional "
                    .$bounds['open'].' - '.$bounds['close']
                    .'). Silakan pilih tanggal kunjungan lain.');
            }
        }

        $total = 0;
        $ticketData = [];
        $adultQty = 0;
        $studentQty = 0;
        $childQty = 0;

        return DB::transaction(function () use ($request, $museum, $total, $ticketData, $adultQty, $studentQty, $childQty, $isRombongan) {

            Booking::where('visit_date', $request->visit_date)
                ->whereNotIn('status', ['cancelled', 'failed'])
                ->lockForUpdate()
                ->get();

            $specialDate = $museum->specialDateFor($request->visit_date);

            foreach ($museum->tickets as $ticket) {
                $qty = (int) $request->input('ticket_'.$ticket->id, 0);

                if ($qty <= 0) {
                    continue;
                }

                // Cek apakah Admin Museum menetapkan penambahan kuota harian khusus (Quota Override) pada tanggal ini
                $slot = ($specialDate && $specialDate->quota_override !== null)
                    ? (int) $specialDate->quota_override
                    : (int) $ticket->slot;

                // Hitung berapa banyak yang sudah terjual untuk kategori tiket ini,
                // KHUSUS di tanggal kunjungan yang dipilih.
                $sudahTerjual = $this->getSoldQty($ticket->id, $request->visit_date);
                $sisaKuota = max(0, $slot - $sudahTerjual);

                if ($qty > $sisaKuota) {
                    return $this->backWithError("Kuota tiket \"{$ticket->ticket_name}\" untuk tanggal {$request->visit_date} tidak mencukupi. Sisa kuota: {$sisaKuota}.");
                }

                $total += $qty * $ticket->price;

                $ticketData[] = [
                    'ticket_id' => $ticket->id,
                    'ticket_name' => $ticket->ticket_name,
                    'qty' => $qty,
                    'price' => (int) $ticket->price,
                ];

                $nameLower = strtolower($ticket->ticket_name);
                if (str_contains($nameLower, 'anak') || str_contains($nameLower, 'child')) {
                    $childQty += $qty;
                } elseif (str_contains($nameLower, 'pelajar') || str_contains($nameLower, 'mahasiswa') || str_contains($nameLower, 'student')) {
                    $studentQty += $qty;
                } else {
                    $adultQty += $qty;
                }
            }

            if (empty($ticketData)) {
                return $this->backWithError('Pilih minimal 1 tiket sebelum melanjutkan.');
            }

            // Pastikan jumlah anggota yang diisi sesuai dengan total tiket yang dipilih
            $totalTiket = $adultQty + $studentQty + $childQty;
            if ((int) $request->jumlah_anggota !== $totalTiket) {
                return $this->backWithError("Jumlah anggota ({$request->jumlah_anggota} orang) harus sama dengan total tiket yang dipilih ({$totalTiket} tiket).");
            }

            // Kalkulasi Promo Diskon jika ada
            $discountAmount = 0;
            $promoId = null;
            $promoCode = null;

            if ($request->filled('promo_code')) {
                $code = strtoupper(trim($request->promo_code));
                $promo = Promo::where('code', $code)
                    ->where(function ($q) use ($museum) {
                        $q->where('museum_id', $museum->id)
                            ->orWhereNull('museum_id');
                    })
                    ->lockForUpdate()
                    ->first();

                if ($promo && $promo->isValid($request->visit_date)) {
                    $discountAmount = $promo->calculateDiscount($total);
                    if ($discountAmount > 0) {
                        $claimed = Promo::where('id', $promo->id)
                            ->where(function ($q) {
                                $q->where('quota', '<=', 0)
                                    ->orWhereColumn('used_count', '<', 'quota');
                            })
                            ->increment('used_count');

                        if ($claimed > 0) {
                            $promoId = $promo->id;
                            $promoCode = $promo->code;
                        } else {
                            $discountAmount = 0;
                        }
                    }
                }
            }

            $finalPrice = max(0, $total - $discountAmount);

            $manifestInput = $request->input('manifest');
            $manifestData = null;
            if (! empty($manifestInput)) {
                if (is_array($manifestInput)) {
                    $manifestData = $manifestInput;
                } elseif (is_string($manifestInput)) {
                    $decoded = json_decode($manifestInput, true);
                    $manifestData = is_array($decoded) ? $decoded : [$manifestInput];
                }
            }

            $booking = Booking::create([
                'user_id' => Auth::id(),
                'nama_penanggung_jawab' => $request->nama_penanggung_jawab,
                'jumlah_anggota' => $request->jumlah_anggota,
                'kota_asal' => $request->kota_asal,
                'no_hp' => $request->no_hp,
                'museum_id' => $museum->id,
                'promo_id' => $promoId,
                'promo_code' => $promoCode,
                'discount_amount' => $discountAmount,
                'visit_date' => $request->visit_date,
                'time_slot' => $request->time_slot,
                'adult_qty' => $adultQty,
                'student_qty' => $studentQty,
                'child_qty' => $childQty,
                'total_price' => $finalPrice,
                'ticket_summary' => json_encode($ticketData),
                'status' => 'pending',
                'is_rombongan' => $isRombongan,
                'manifest' => $manifestData,
            ]);

            rescue(fn () => app(NotificationService::class)->notifyBookingCreated($booking));

            return redirect()
                ->route('user.payment', $booking->id)
                ->with('success', 'Data booking berhasil disimpan. Silakan lanjutkan ke pembayaran.')
                ->with('swal_success', 'Data booking berhasil disimpan. Silakan lanjutkan ke pembayaran.');
        });
    }

    /**
     * Endpoint validasi kupon promo saat checkout online (Fitur E Admin).
     */
    public function checkPromo(Request $request, Museum $museum)
    {
        $request->validate([
            'promo_code' => 'required|string',
            'total_price' => 'required|integer|min:0',
            'visit_date' => 'nullable|date',
        ]);

        $code = strtoupper(trim($request->promo_code));
        $totalPrice = (int) $request->total_price;
        $visitDate = $request->visit_date ?? now()->toDateString();

        $promo = Promo::where('code', $code)
            ->where(function ($q) use ($museum) {
                $q->where('museum_id', $museum->id)
                    ->orWhereNull('museum_id');
            })
            ->first();

        if (! $promo) {
            return response()->json([
                'valid' => false,
                'message' => "Kode promo \"{$code}\" tidak ditemukan untuk museum ini.",
            ], 404);
        }

        if ($promo->isExpired()) {
            return response()->json([
                'valid' => false,
                'message' => "Kupon promo \"{$code}\" sudah kedaluwarsa dan tidak dapat digunakan.",
            ], 422);
        }

        if (! $promo->isValid($visitDate)) {
            return response()->json([
                'valid' => false,
                'message' => "Kupon promo \"{$code}\" sudah tidak aktif atau telah habis kuotanya.",
            ], 422);
        }

        if ($totalPrice < $promo->min_total_price) {
            $minFormatted = number_format($promo->min_total_price, 0, ',', '.');

            return response()->json([
                'valid' => false,
                'message' => "Minimal total belanja untuk promo ini adalah Rp {$minFormatted}.",
            ], 422);
        }

        $discount = $promo->calculateDiscount($totalPrice);

        return response()->json([
            'valid' => true,
            'promo_id' => $promo->id,
            'code' => $promo->code,
            'title' => $promo->title,
            'discount' => $discount,
            'final_total' => max(0, $totalPrice - $discount),
            'message' => "Kupon \"{$promo->title}\" berhasil diterapkan!",
        ]);
    }

    public function checkQuota(Request $request, Museum $museum)
    {
        $request->validate([
            'visit_date' => 'required|date',
        ]);

        $museum->load('tickets');

        $specialDate = $museum->specialDateFor($request->visit_date);
        $isClosed = $museum->isClosedOnDate($request->visit_date);

        $result = [];

        foreach ($museum->tickets as $ticket) {
            $slot = ($specialDate && $specialDate->quota_override !== null)
                ? $specialDate->quota_override
                : $ticket->slot;

            $terjual = $this->getSoldQty($ticket->id, $request->visit_date);

            $result[$ticket->id] = [
                'slot' => $slot,
                'terjual' => $terjual,
                'sisa' => $isClosed ? 0 : max(0, $slot - $terjual),
                'is_closed' => $isClosed,
                'notes' => $specialDate?->notes,
            ];
        }

        return response()->json($result);
    }

    public function getSoldQty(int $ticketId, string $visitDate): int
    {
        return Booking::where('visit_date', $visitDate)
            ->whereNotIn('status', ['cancelled', 'failed'])
            ->get()
            ->sum(function ($booking) use ($ticketId) {
                $items = json_decode($booking->ticket_summary, true) ?? [];

                foreach ($items as $item) {
                    if (($item['ticket_id'] ?? null) == $ticketId) {
                        return $item['qty'];
                    }
                }

                return 0;
            });
    }

    public function cancel(Request $request, Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403, 'Booking ini bukan milik kamu.');
        }

        if (in_array($booking->status, ['cancelled', 'expired'])) {
            return $this->backWithError('Booking ini sudah tidak bisa dibatalkan.', false);
        }

        $sudahDipakai = $booking->transactions()->whereNotNull('used_at')->exists();
        if ($sudahDipakai) {
            return $this->backWithError('Tiket sudah digunakan, tidak bisa dibatalkan.', false);
        }

        $sudahBayar = $booking->transactions()->where('payment_status', 'paid')->exists();

        if ($sudahBayar) {
            $museum = $booking->museum;
            $visitStart = Carbon::parse($booking->visit_date.' '.($museum->opening_time ?? '00:00:00'));
            $cutoff = $visitStart->copy()->subHours(12);

            if (now()->greaterThan($cutoff)) {
                return $this->backWithError('Pembatalan untuk tiket yang sudah dibayar hanya bisa dilakukan maksimal 12 jam sebelum kunjungan.', false);
            }
        }

        $validated = $request->validate([
            'cancellation_reason' => 'required|string|max:500',
        ], [
            'cancellation_reason.required' => 'Alasan pembatalan wajib diisi.',
        ]);

        $cancelResult = DB::transaction(function () use ($booking, $validated) {
            $lockedBooking = Booking::where('id', $booking->id)->lockForUpdate()->firstOrFail();

            if (in_array($lockedBooking->status, ['cancelled', 'expired'])) {
                return 'already_cancelled';
            }

            if ($lockedBooking->transactions()->whereNotNull('used_at')->lockForUpdate()->exists()) {
                return 'already_used';
            }

            $lockedBooking->update([
                'status' => 'cancelled',
                'cancellation_reason' => $validated['cancellation_reason'],
                'cancelled_at' => now(),
            ]);

            // Sinkronkan status payment pada seluruh transaksi yang dibatalkan
            $txIds = $lockedBooking->transactions()
                ->whereIn('payment_status', ['pending', 'paid'])
                ->lockForUpdate()
                ->pluck('id');

            $lockedBooking->transactions()
                ->whereIn('id', $txIds)
                ->update(['payment_status' => 'cancelled']);

            Payment::whereIn('transaction_id', $txIds)
                ->update(['payment_status' => 'failed']);

            // Kembalikan kuota kupon diskon promo yang sempat diklaim
            if ($lockedBooking->promo_id) {
                Promo::where('id', $lockedBooking->promo_id)
                    ->where('used_count', '>', 0)
                    ->decrement('used_count');
            }

            rescue(fn () => app(NotificationService::class)->notifyBookingCancelled($lockedBooking, $validated['cancellation_reason']));

            return 'ok';
        });

        if ($cancelResult === 'already_cancelled') {
            return $this->backWithError('Booking ini sudah tidak bisa dibatalkan.', false);
        }

        if ($cancelResult === 'already_used') {
            return $this->backWithError('Tiket sudah digunakan, tidak bisa dibatalkan.', false);
        }

        return redirect()
            ->route('user.profile')
            ->with('success', 'Booking berhasil dibatalkan.')
            ->with('swal_success', 'Booking berhasil dibatalkan.');
    }

    /**
     * Fitur Kebijakan Pengubahan Jadwal Mandiri (Reschedule Policy Engine).
     * Aturan: Status lunas/confirmed, kuota reschedule maks 1x, dan pengajuan minimal H-1 sebelum tanggal kunjungan awal.
     */
    public function reschedule(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengubah jadwal booking ini.');
        }

        if (! $booking->isReschedulable()) {
            return $this->backWithError('Tiket tidak memenuhi syarat perubahan jadwal (pengubahan mandiri hanya berlaku untuk tiket aktif berstatus lunas, maksimal 1 kali, dan diajukan selambat-lambatnya H-1 sebelum tanggal kunjungan awal).', false);
        }

        $request->validate([
            'new_visit_date' => 'required|date|after:today',
            'new_time_slot' => 'nullable|string|max:50',
        ], [
            'new_visit_date.required' => 'Tanggal kunjungan baru wajib dipilih.',
            'new_visit_date.after' => 'Tanggal kunjungan baru harus di masa mendatang (minimal besok).',
        ]);

        $museum = $booking->museum;

        if ($museum->isClosedOnDate($request->new_visit_date)) {
            return $this->backWithError("Museum \"{$museum->name}\" tutup pada tanggal {$request->new_visit_date}. Silakan pilih tanggal lain.");
        }

        // Cek ketersediaan kuota tiket di tanggal baru
        $ticketSummary = json_decode($booking->ticket_summary, true);
        if (is_array($ticketSummary)) {
            $specialDate = $museum->specialDateFor($request->new_visit_date);

            foreach ($ticketSummary as $item) {
                $ticketId = $item['ticket_id'] ?? null;
                $qty = (int) ($item['qty'] ?? 0);
                if (! $ticketId || $qty <= 0) {
                    continue;
                }

                $ticket = $museum->tickets()->find($ticketId);
                if ($ticket) {
                    $slot = ($specialDate && $specialDate->quota_override !== null)
                        ? (int) $specialDate->quota_override
                        : (int) $ticket->slot;

                    $sudahTerjual = $this->getSoldQty($ticket->id, $request->new_visit_date);
                    $sisaKuota = max(0, $slot - $sudahTerjual);

                    if ($qty > $sisaKuota) {
                        return $this->backWithError("Kuota tiket \"{$ticket->ticket_name}\" pada tanggal {$request->new_visit_date} tidak mencukupi (sisa: {$sisaKuota}).");
                    }
                }
            }
        }

        DB::transaction(function () use ($booking, $request) {
            $oldDate = $booking->visit_date;

            $booking->update([
                'visit_date' => $request->new_visit_date,
                'time_slot' => $request->new_time_slot ?? $booking->time_slot,
                'reschedule_count' => (int) $booking->reschedule_count + 1,
                'original_visit_date' => $booking->original_visit_date ?? $oldDate,
            ]);

            // Catat log kejadian gate pada transaksi terkait untuk transparansi petugas
            $booking->transactions()->update([
                'gate_notes' => 'Jadwal kunjungan diubah mandiri oleh pengunjung dari '.
                    Carbon::parse($oldDate)->translatedFormat('d M Y').
                    ' ke '.Carbon::parse($request->new_visit_date)->translatedFormat('d M Y').
                    ($request->new_time_slot ? " ({$request->new_time_slot})" : ''),
            ]);
        });

        $formattedNewDate = Carbon::parse($request->new_visit_date)->translatedFormat('d F Y');
        $msg = "Jadwal kunjungan Anda berhasil diubah menjadi {$formattedNewDate}".
            ($request->new_time_slot ? " ({$request->new_time_slot})" : '').'. E-tiket Anda telah diperbarui.';

        return back()->with('success', $msg)->with('swal_success', $msg);
    }

    private function backWithError(string $message, bool $withInput = true)
    {
        $response = back();
        if ($withInput) {
            $response = $response->withInput();
        }

        return $response->with('error', $message)->with('swal_error', $message);
    }
}
