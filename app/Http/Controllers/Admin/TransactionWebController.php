<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\Transaction;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionWebController extends Controller
{
    /**
     * Rekap Tutup Kas Harian (Fitur D Admin).
     */
    public function rekapKas(Request $request)
    {
        $data = $this->getRekapKasData($request);

        return view('admin.transactions.rekap', $data);
    }

    /**
     * Halaman Cetak Dokumen Rekapitulasi Kas (Pratinjau Dokumen PDF / Kertas Resmi).
     */
    public function printRekapKas(Request $request)
    {
        $data = $this->getRekapKasData($request);

        return view('admin.transactions.rekap-print', $data);
    }

    /**
     * Helper data kalkulasi rekap kas museum (harian, mingguan, bulanan, tahunan 1 tahun).
     */
    private function getRekapKasData(Request $request): array
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        $periodData = $this->resolveRekapPeriod($request);

        $query = Transaction::with(['booking.user', 'booking.museum', 'booking.promo'])
            ->where('payment_status', 'paid')
            ->whereBetween('created_at', [$periodData['startDate'], $periodData['endDate']])
            ->when(! $isSuperAdmin, function ($q) use ($user) {
                $q->whereHas('booking', function ($bq) use ($user) {
                    $bq->where('museum_id', $user->museum_id);
                });
            });

        $transactions = (clone $query)->orderBy('created_at', 'desc')->get();

        $totalCash = $transactions->filter(function ($t) {
            $m = strtolower($t->payment_method ?? '');

            return in_array($m, ['cash', 'tunai', 'loket', 'manual']);
        })->sum('total_amount');

        $totalDigital = $transactions->filter(function ($t) {
            $m = strtolower($t->payment_method ?? '');

            return ! in_array($m, ['cash', 'tunai', 'loket', 'manual']);
        })->sum('total_amount');

        $totalAmount = $transactions->sum('total_amount');
        $totalDiscounts = $transactions->sum(function ($t) {
            return $t->booking->discount_amount ?? 0;
        });

        $totalPax = $transactions->sum(function ($t) {
            $b = $t->booking;
            $paxFromQtys = $b ? ((int) ($b->adult_qty ?? 0) + (int) ($b->student_qty ?? 0) + (int) ($b->child_qty ?? 0)) : 0;

            return $paxFromQtys > 0 ? $paxFromQtys : (int) (($b?->jumlah_anggota ?: $t->scanned_pax) ?: 1);
        });

        return array_merge($periodData, compact(
            'transactions',
            'totalCash',
            'totalDigital',
            'totalAmount',
            'totalDiscounts',
            'totalPax',
            'isSuperAdmin'
        ));
    }

    /**
     * Tentukan rentang waktu rekap kas museum (harian, mingguan, bulanan, atau tahunan 1 tahun saja).
     *
     * @return array<string, mixed>
     */
    private function resolveRekapPeriod(Request $request): array
    {
        $period = (string) $request->input('period', 'daily');
        if (! in_array($period, ['daily', 'weekly', 'monthly', 'yearly'], true)) {
            $period = 'daily';
        }

        $today = Carbon::today();
        $date = (string) $request->input('date', $today->toDateString());
        $month = (string) $request->input('month', $today->format('Y-m'));
        // Rekap tahunan dibatasi hanya selama 1 tahun berjalan
        $year = $today->year;

        if ($period === 'weekly') {
            $anchor = Carbon::parse($date);
            $startDate = $anchor->copy()->startOfWeek();
            $endDate = $anchor->copy()->endOfWeek();
            $periodLabel = 'Mingguan ('.$startDate->translatedFormat('d M Y').' - '.$endDate->translatedFormat('d M Y').')';
            $periodTitle = 'Mingguan';
            $filenameSuffix = 'mingguan-'.$startDate->format('Ymd').'-'.$endDate->format('Ymd');
        } elseif ($period === 'monthly') {
            $anchor = preg_match('/^\d{4}-\d{2}$/', $month) ? Carbon::createFromFormat('Y-m', $month) : $today->copy();
            $month = $anchor->format('Y-m');
            $startDate = $anchor->copy()->startOfMonth();
            $endDate = $anchor->copy()->endOfMonth();
            $periodLabel = 'Bulanan ('.$startDate->translatedFormat('F Y').')';
            $periodTitle = 'Bulanan';
            $filenameSuffix = 'bulanan-'.$month;
        } elseif ($period === 'yearly') {
            $startDate = Carbon::create($year, 1, 1)->startOfDay();
            $endDate = Carbon::create($year, 12, 31)->endOfDay();
            $periodLabel = 'Tahunan — Tahun '.$year.' (Rekap 1 Tahun)';
            $periodTitle = 'Tahunan';
            $filenameSuffix = 'tahunan-'.$year;
        } else {
            $anchor = Carbon::parse($date);
            $date = $anchor->toDateString();
            $startDate = $anchor->copy()->startOfDay();
            $endDate = $anchor->copy()->endOfDay();
            $periodLabel = 'Harian ('.$startDate->translatedFormat('d F Y').')';
            $periodTitle = 'Harian';
            $filenameSuffix = 'harian-'.$date;
        }

        return compact(
            'period',
            'date',
            'month',
            'year',
            'startDate',
            'endDate',
            'periodLabel',
            'periodTitle',
            'filenameSuffix'
        );
    }

    /**
     * Ekspor Laporan Transaksi ke format CSV (Fitur D Admin).
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        $periodData = $this->resolveRekapPeriod($request);

        $query = Transaction::with(['booking.user', 'booking.museum', 'booking.promo'])
            ->where('payment_status', 'paid')
            ->whereBetween('created_at', [$periodData['startDate'], $periodData['endDate']])
            ->when(! $isSuperAdmin, function ($q) use ($user) {
                $q->whereHas('booking', function ($bq) use ($user) {
                    $bq->where('museum_id', $user->museum_id);
                });
            })
            ->orderBy('created_at', 'desc');

        $filename = 'rekap-kas-museum-'.$periodData['filenameSuffix'].'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($query) {
            $handle = fopen('php://output', 'w');
            // Write UTF-8 BOM for proper Excel rendering
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'No. Invoice',
                'Museum',
                'Nama Pengunjung',
                'No. HP',
                'Metode Pembayaran',
                'Subtotal (Rp)',
                'Diskon Promo (Rp)',
                'Total Bayar (Rp)',
                'Status',
                'Waktu Transaksi',
            ]);

            $query->chunk(100, function ($transactions) use ($handle) {
                foreach ($transactions as $tx) {
                    $booking = $tx->booking;
                    fputcsv($handle, [
                        $tx->invoice_code,
                        $booking->museum->name ?? '-',
                        $booking->nama_penanggung_jawab ?? ($booking->user->name ?? '-'),
                        $booking->no_hp ?? '-',
                        strtoupper($tx->payment_method ?? 'ONLINE'),
                        $tx->subtotal ?? $tx->total_amount,
                        $booking->discount_amount ?? 0,
                        $tx->total_amount,
                        strtoupper($tx->payment_status),
                        $tx->created_at?->format('Y-m-d H:i:s') ?? '-',
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Penjualan Tiket Langsung di Loket Fisik / POS Walk-in (Fitur D Admin).
     */
    public function posStore(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        $validated = $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'qty' => 'required|integer|min:1|max:100',
            'nama_penanggung_jawab' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:30',
            'payment_method' => 'required|in:tunai,cash,qris,debit',
        ], [
            'ticket_id.required' => 'Kategori tiket wajib dipilih.',
            'qty.required' => 'Jumlah tiket wajib diisi.',
            'qty.min' => 'Jumlah tiket minimal 1.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
        ]);

        $ticket = Ticket::with('museum')->findOrFail($validated['ticket_id']);

        abort_if(! $isSuperAdmin && $ticket->museum_id !== $user->museum_id, 403, 'Anda tidak berhak menjual tiket untuk museum lain.');

        $qty = (int) $validated['qty'];
        $total = $ticket->price * $qty;
        $today = Carbon::today()->toDateString();
        $namaPengunjung = ! empty(trim($validated['nama_penanggung_jawab'] ?? '')) ? trim($validated['nama_penanggung_jawab']) : 'Pengunjung Loket Fisik';
        $method = strtolower($validated['payment_method']) === 'cash' ? 'tunai' : strtolower($validated['payment_method']);

        $transaction = DB::transaction(function () use ($ticket, $qty, $total, $today, $namaPengunjung, $method, $validated, $user) {
            $booking = Booking::create([
                'user_id' => $user->id,
                'museum_id' => $ticket->museum_id,
                'nama_penanggung_jawab' => $namaPengunjung,
                'kota_asal' => 'Loket Fisik',
                'no_hp' => $validated['no_hp'] ?? '-',
                'jumlah_anggota' => $qty,
                'visit_date' => $today,
                'adult_qty' => $qty,
                'student_qty' => 0,
                'child_qty' => 0,
                'total_price' => $total,
                'status' => 'confirmed',
                'is_rombongan' => $qty >= 6,
                'ticket_summary' => json_encode([
                    [
                        'ticket_id' => $ticket->id,
                        'ticket_name' => $ticket->ticket_name,
                        'qty' => $qty,
                        'price' => (int) $ticket->price,
                    ],
                ]),
            ]);

            $tx = Transaction::create([
                'booking_id' => $booking->id,
                'invoice_code' => 'POS-'.strtoupper(Str::random(8)),
                'payment_method' => $method,
                'subtotal' => $total,
                'total_amount' => $total,
                'payment_status' => 'paid',
                'used_at' => now(),
                'scanned_by_user_id' => $user->id,
                'scanned_pax' => $qty,
                'gate_incident_tag' => 'Loket Fisik (Walk-in)',
                'gate_notes' => 'Pembelian langsung di loket kasir museum.',
            ]);

            Payment::create([
                'transaction_id' => $tx->id,
                'payment_method' => $method,
                'amount' => $total,
                'payment_status' => 'paid',
                'paid_at' => now(),
            ]);

            rescue(fn () => app(NotificationService::class)->notifyPaymentSuccess($tx));

            return $tx;
        });

        return redirect()
            ->route('admin.transactions.rekap')
            ->with('success', "Tiket loket berhasil diterbitkan untuk {$qty} pengunjung (Invoice: {$transaction->invoice_code}). Transaksi otomatis tercatat pada Rekap Kas Harian.");
    }
}
