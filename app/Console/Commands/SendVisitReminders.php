<?php

namespace App\Console\Commands;

use App\Models\SystemNotification;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendVisitReminders extends Command
{
    protected $signature = 'itihasa:send-visit-reminders';

    protected $description = 'Kirim notifikasi pengingat H-1 kepada pengunjung yang memiliki tiket aktif untuk besok.';

    public function handle(): int
    {
        $tomorrow = Carbon::tomorrow()->toDateString();

        $transactions = Transaction::with(['booking.museum', 'booking.user'])
            ->where('payment_status', 'paid')
            ->whereNull('used_at')
            ->whereHas('booking', function ($q) use ($tomorrow) {
                $q->whereDate('visit_date', $tomorrow)
                    ->whereNotIn('status', ['cancelled', 'failed', 'expired']);
            })
            ->get();

        $sentCount = 0;

        foreach ($transactions as $transaction) {
            $booking = $transaction->booking;
            if (! $booking || ! $booking->user_id) {
                continue;
            }

            $alreadyReminded = SystemNotification::where('user_id', $booking->user_id)
                ->where('category', 'visit_reminder')
                ->where('action_url', route('user.ticket', $transaction->id))
                ->exists();

            if ($alreadyReminded) {
                continue;
            }

            $museumName = $booking->museum?->name ?? 'Museum Itihasa';
            $visitDateLabel = Carbon::parse($booking->visit_date)->translatedFormat('d F Y');
            $sessionLabel = $booking->time_slot ? " (Sesi {$booking->time_slot} WIB)" : '';

            SystemNotification::create([
                'user_id' => $booking->user_id,
                'category' => 'visit_reminder',
                'title' => 'Pengingat Kunjungan Besok: '.$museumName,
                'message' => "Jadwal kunjungan Anda ke {$museumName} jatuh pada besok, {$visitDateLabel}{$sessionLabel}. Siapkan E-Tiket QR ({$transaction->invoice_code}) sebelum tiba di lokasi.",
                'data' => [
                    'transaction_id' => $transaction->id,
                    'booking_id' => $booking->id,
                    'invoice_code' => $transaction->invoice_code,
                    'visit_date' => $booking->visit_date,
                ],
                'action_url' => route('user.ticket', $transaction->id),
                'urgency' => 'info',
            ]);

            $sentCount++;
        }

        $this->info("Pengingat kunjungan H-1 berhasil dikirim ke {$sentCount} pengunjung.");

        return self::SUCCESS;
    }
}
