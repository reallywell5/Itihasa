<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Requests\Petugas\StoreOfflineBookingRequest;
use App\Models\Booking;
use App\Models\Museum;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OfflineBookingController extends Controller
{
    public function create(): View
    {
        $user = auth()->user();
        $museum = $user->museum_id
            ? Museum::with(['tickets' => fn ($q) => $q->orderBy('id')])->find($user->museum_id)
            : null;

        if (! $museum) {
            return view('petugas.offline-booking.create', [
                'museum' => null,
                'tickets' => collect(),
                'adultTicket' => null,
                'childTicket' => null,
                'timeSlots' => [],
                'todayDate' => now()->toDateString(),
            ]);
        }

        $tickets = $museum->tickets;
        [$adultTicket, $childTicket] = $this->resolveGroupTickets($tickets);

        return view('petugas.offline-booking.create', [
            'museum' => $museum,
            'tickets' => $tickets,
            'adultTicket' => $adultTicket,
            'childTicket' => $childTicket,
            'timeSlots' => $museum->getTimeSlots(),
            'todayDate' => now()->toDateString(),
        ]);
    }

    public function store(StoreOfflineBookingRequest $request): RedirectResponse
    {
        $user = auth()->user();
        $museum = $user->museum_id
            ? Museum::with(['tickets' => fn ($q) => $q->orderBy('id')])->find($user->museum_id)
            : null;

        if (! $museum) {
            return back()
                ->withInput()
                ->with('error', 'Akun petugas Anda belum terhubung dengan museum mana pun. Hubungi Admin.');
        }

        $validated = $request->validated();
        $bookingType = $validated['booking_type'];
        $visitDate = now()->toDateString();
        $defaultSlot = $museum->getTimeSlots()[0]['time'] ?? null;
        $timeSlot = $validated['time_slot'] ?? $defaultSlot;
        $paymentMethod = $validated['payment_method'];

        $ticketLines = [];
        $adultQty = 0;
        $studentQty = 0;
        $childQty = 0;
        $totalPrice = 0;
        $totalPax = 0;

        if ($bookingType === 'individu') {
            $ticket = Ticket::where('museum_id', $museum->id)
                ->findOrFail($validated['ticket_id']);

            $qty = (int) $validated['quantity'];
            $totalPrice = $qty * (int) $ticket->price;
            $totalPax = $qty;

            $ticketLines[] = [
                'ticket_id' => $ticket->id,
                'ticket_name' => $ticket->ticket_name,
                'qty' => $qty,
                'price' => (int) $ticket->price,
            ];

            [$adultQty, $studentQty, $childQty] = $this->classifyTicketQty($ticket->ticket_name, $qty);
        } else {
            [$fallbackAdult, $fallbackChild] = $this->resolveGroupTickets($museum->tickets);

            $reqAdultQty = (int) ($validated['adult_qty'] ?? 0);
            $reqChildQty = (int) ($validated['child_qty'] ?? 0);

            if ($reqAdultQty > 0) {
                $adultTicket = ! empty($validated['adult_ticket_id'])
                    ? Ticket::where('museum_id', $museum->id)->findOrFail($validated['adult_ticket_id'])
                    : $fallbackAdult;

                if (! $adultTicket) {
                    return back()->withInput()->with('error', 'Tiket kategori Dewasa tidak tersedia untuk museum ini.');
                }

                $adultQty += $reqAdultQty;
                $totalPrice += $reqAdultQty * (int) $adultTicket->price;
                $ticketLines[] = [
                    'ticket_id' => $adultTicket->id,
                    'ticket_name' => $adultTicket->ticket_name.' (Dewasa)',
                    'qty' => $reqAdultQty,
                    'price' => (int) $adultTicket->price,
                ];
            }

            if ($reqChildQty > 0) {
                $childTicket = ! empty($validated['child_ticket_id'])
                    ? Ticket::where('museum_id', $museum->id)->findOrFail($validated['child_ticket_id'])
                    : $fallbackChild;

                if (! $childTicket) {
                    return back()->withInput()->with('error', 'Tiket kategori Anak-anak tidak tersedia untuk museum ini.');
                }

                $childQty += $reqChildQty;
                $totalPrice += $reqChildQty * (int) $childTicket->price;
                $ticketLines[] = [
                    'ticket_id' => $childTicket->id,
                    'ticket_name' => $childTicket->ticket_name.' (Anak-anak)',
                    'qty' => $reqChildQty,
                    'price' => (int) $childTicket->price,
                ];
            }

            $totalPax = $reqAdultQty + $reqChildQty;
        }

        $transaction = DB::transaction(function () use (
            $user,
            $museum,
            $validated,
            $bookingType,
            $visitDate,
            $timeSlot,
            $paymentMethod,
            $adultQty,
            $studentQty,
            $childQty,
            $totalPrice,
            $totalPax,
            $ticketLines
        ): Transaction {
            $isRombongan = $bookingType === 'rombongan';
            $namaRombongan = $isRombongan ? trim((string) ($validated['nama_rombongan'] ?? '')) : null;

            $booking = Booking::create([
                'user_id' => $user->id,
                'museum_id' => $museum->id,
                'nama_penanggung_jawab' => trim($validated['nama_lengkap']),
                'nama_rombongan' => $namaRombongan,
                'jumlah_anggota' => $totalPax,
                'kota_asal' => 'Loket Offline',
                'no_hp' => '-',
                'visit_date' => $visitDate,
                'time_slot' => $timeSlot,
                'adult_qty' => $adultQty,
                'student_qty' => $studentQty,
                'child_qty' => $childQty,
                'total_price' => $totalPrice,
                'status' => 'confirmed',
                'ticket_summary' => json_encode($ticketLines),
                'is_rombongan' => $isRombongan,
                'is_offline' => true,
                'manifest' => $isRombongan && $namaRombongan ? [$namaRombongan] : null,
            ]);

            $invoiceCode = 'ITH-OFF-'.strtoupper(Str::random(8));

            $transaction = Transaction::create([
                'booking_id' => $booking->id,
                'invoice_code' => $invoiceCode,
                'payment_method' => $paymentMethod,
                'subtotal' => $totalPrice,
                'total_amount' => $totalPrice,
                'payment_status' => 'paid',
                'used_at' => now(),
                'scanned_by_user_id' => $user->id,
                'scanned_pax' => $totalPax,
            ]);

            Payment::create([
                'transaction_id' => $transaction->id,
                'payment_method' => $paymentMethod,
                'amount' => $totalPrice,
                'payment_status' => 'paid',
                'paid_at' => now(),
            ]);

            return $transaction;
        });

        return redirect()
            ->route('petugas.offline-booking.receipt', $transaction->id)
            ->with('success', "Pembelian tiket offline ({$transaction->invoice_code}) berhasil dicatat.");
    }

    public function receipt(Transaction $transaction): View
    {
        $transaction->load(['booking.museum', 'payment', 'scannedBy']);

        $user = auth()->user();
        if (! $user->museum_id || (int) $transaction->booking?->museum_id !== (int) $user->museum_id) {
            abort(403, 'Anda tidak memiliki akses ke transaksi museum lain.');
        }

        return view('petugas.offline-booking.receipt', compact('transaction'));
    }

    /**
     * Cocokkan tiket Dewasa dan Anak-anak secara dinamis dari daftar tiket museum.
     *
     * @param  Collection<int, Ticket>  $tickets
     * @return array{0: ?Ticket, 1: ?Ticket}
     */
    private function resolveGroupTickets(Collection $tickets): array
    {
        if ($tickets->isEmpty()) {
            return [null, null];
        }

        $adultTicket = $tickets->first(function (Ticket $t): bool {
            $name = strtolower($t->ticket_name);

            return str_contains($name, 'dewasa') || str_contains($name, 'adult') || str_contains($name, 'umum');
        }) ?? $tickets->first();

        $childTicket = $tickets->first(function (Ticket $t): bool {
            $name = strtolower($t->ticket_name);

            return str_contains($name, 'anak') || str_contains($name, 'child');
        }) ?? $tickets->first(function (Ticket $t): bool {
            $name = strtolower($t->ticket_name);

            return str_contains($name, 'pelajar') || str_contains($name, 'mahasiswa') || str_contains($name, 'student');
        }) ?? $tickets->first(fn (Ticket $t): bool => $t->id !== $adultTicket->id) ?? $adultTicket;

        return [$adultTicket, $childTicket];
    }

    /**
     * @return array{0: int, 1: int, 2: int}
     */
    private function classifyTicketQty(string $ticketName, int $qty): array
    {
        $nameLower = strtolower($ticketName);
        if (str_contains($nameLower, 'anak') || str_contains($nameLower, 'child')) {
            return [0, 0, $qty];
        }
        if (str_contains($nameLower, 'pelajar') || str_contains($nameLower, 'mahasiswa') || str_contains($nameLower, 'student')) {
            return [0, $qty, 0];
        }

        return [$qty, 0, 0];
    }
}
