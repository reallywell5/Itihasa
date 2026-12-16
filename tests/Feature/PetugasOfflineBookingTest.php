<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Museum;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetugasOfflineBookingTest extends TestCase
{
    use RefreshDatabase;

    private Museum $museumA;

    private Museum $museumB;

    private Ticket $adultTicketA;

    private Ticket $childTicketA;

    private Ticket $ticketB;

    private User $petugasA;

    private User $petugasNoMuseum;

    private User $visitorUser;

    private User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-12-16 10:00:00');

        $this->museumA = Museum::create([
            'name' => 'Museum Barli',
            'category' => 'seni',
            'status' => 'active',
            'address' => 'Jl. Prof. Dr. Sutami No. 91, Bandung',
            'description' => 'Museum seni rupa di Bandung.',
            'opening_time' => '09:00',
            'closing_time' => '17:00',
        ]);

        $this->museumB = Museum::create([
            'name' => 'Museum Geologi Bandung',
            'category' => 'alam',
            'status' => 'active',
            'address' => 'Jl. Diponegoro No. 57, Bandung',
            'description' => 'Museum geologi dan fosil.',
            'opening_time' => '09:00',
            'closing_time' => '16:00',
        ]);

        $this->adultTicketA = Ticket::create([
            'museum_id' => $this->museumA->id,
            'ticket_name' => 'Dewasa',
            'price' => 20000,
            'slot' => 100,
        ]);

        $this->childTicketA = Ticket::create([
            'museum_id' => $this->museumA->id,
            'ticket_name' => 'Anak-anak',
            'price' => 10000,
            'slot' => 100,
        ]);

        $this->ticketB = Ticket::create([
            'museum_id' => $this->museumB->id,
            'ticket_name' => 'Dewasa',
            'price' => 25000,
            'slot' => 100,
        ]);

        $this->petugasA = User::create([
            'name' => 'Petugas Loket Barli',
            'email' => 'petugas.barli@test.com',
            'password' => bcrypt('password123'),
            'role' => 'staff',
            'museum_id' => $this->museumA->id,
        ]);

        $this->petugasNoMuseum = User::create([
            'name' => 'Petugas Tanpa Museum',
            'email' => 'petugas.null@test.com',
            'password' => bcrypt('password123'),
            'role' => 'staff',
            'museum_id' => null,
        ]);

        $this->visitorUser = User::create([
            'name' => 'Pengunjung Biasa',
            'email' => 'visitor@test.com',
            'password' => bcrypt('password123'),
            'role' => 'visitor',
        ]);

        $this->adminUser = User::create([
            'name' => 'Admin Museum',
            'email' => 'admin@test.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'museum_id' => $this->museumA->id,
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_non_petugas_roles_cannot_access_offline_booking_page(): void
    {
        $this->get(route('petugas.offline-booking.create'))
            ->assertRedirect(route('login'));

        $this->actingAs($this->visitorUser)
            ->get(route('petugas.offline-booking.create'))
            ->assertForbidden();

        $this->actingAs($this->adminUser)
            ->get(route('petugas.offline-booking.create'))
            ->assertForbidden();

        $this->actingAs($this->visitorUser)
            ->post(route('petugas.offline-booking.store'), [])
            ->assertForbidden();
    }

    public function test_petugas_only_sees_own_museum_and_tickets(): void
    {
        $response = $this->actingAs($this->petugasA)
            ->get(route('petugas.offline-booking.create'));

        $response->assertOk();
        $response->assertSee('Museum Barli');
        $response->assertSee('Dewasa');
        $response->assertSee('Anak-anak');
        $response->assertDontSee('Museum Geologi Bandung');
    }

    public function test_petugas_without_museum_sees_warning_and_cannot_submit(): void
    {
        $this->actingAs($this->petugasNoMuseum)
            ->get(route('petugas.offline-booking.create'))
            ->assertOk()
            ->assertSee('Akun Belum Terhubung ke Museum');

        $this->actingAs($this->petugasNoMuseum)
            ->post(route('petugas.offline-booking.store'), [
                'booking_type' => 'individu',
                'nama_lengkap' => 'Budi Santoso',
                'payment_method' => 'cash',
                'ticket_id' => $this->adultTicketA->id,
                'quantity' => 1,
            ])
            ->assertForbidden();
    }

    public function test_submitting_ticket_from_another_museum_is_rejected(): void
    {
        $response = $this->actingAs($this->petugasA)
            ->post(route('petugas.offline-booking.store'), [
                'booking_type' => 'individu',
                'nama_lengkap' => 'Andi Wijaya',
                'payment_method' => 'cash',
                'museum_id' => $this->museumB->id,
                'ticket_id' => $this->ticketB->id,
                'quantity' => 2,
            ]);

        $response->assertSessionHasErrors('ticket_id');
        $this->assertDatabaseCount('bookings', 0);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_petugas_can_create_individu_offline_booking_with_accurate_total(): void
    {
        $response = $this->actingAs($this->petugasA)
            ->post(route('petugas.offline-booking.store'), [
                'booking_type' => 'individu',
                'nama_lengkap' => 'Rina Kartika',
                'payment_method' => 'cash',
                'museum_id' => $this->museumB->id, // harus diabaikan & dipaksa ke museumA
                'ticket_id' => $this->adultTicketA->id,
                'quantity' => 3,
            ]);

        $transaction = Transaction::first();
        $this->assertNotNull($transaction);
        $response->assertRedirect(route('petugas.offline-booking.receipt', $transaction->id));

        $booking = Booking::first();
        $this->assertNotNull($booking);
        $this->assertSame($this->museumA->id, $booking->museum_id);
        $this->assertSame('Rina Kartika', $booking->nama_penanggung_jawab);
        $this->assertSame(3, (int) $booking->jumlah_anggota);
        $this->assertSame(3, (int) $booking->adult_qty);
        $this->assertSame(0, (int) $booking->child_qty);
        $this->assertSame(60000, (int) $booking->total_price);
        $this->assertSame('confirmed', $booking->status);
        $this->assertTrue($booking->is_offline);
        $this->assertFalse($booking->is_rombongan);

        $this->assertSame('paid', $transaction->payment_status);
        $this->assertSame('cash', $transaction->payment_method);
        $this->assertSame(60000, (int) $transaction->total_amount);
        $this->assertSame(3, (int) $transaction->scanned_pax);
        $this->assertNotNull($transaction->used_at);

        $payment = Payment::where('transaction_id', $transaction->id)->first();
        $this->assertNotNull($payment);
        $this->assertSame('paid', $payment->payment_status);
        $this->assertSame(60000, (int) $payment->amount);
    }

    public function test_petugas_can_create_rombongan_offline_booking_with_adult_and_child_tickets(): void
    {
        $response = $this->actingAs($this->petugasA)
            ->post(route('petugas.offline-booking.store'), [
                'booking_type' => 'rombongan',
                'nama_lengkap' => 'Pak Hendra',
                'nama_rombongan' => 'SDN 01 Sukasari',
                'jumlah_anggota' => 15,
                'payment_method' => 'cash',
                'adult_ticket_id' => $this->adultTicketA->id,
                'child_ticket_id' => $this->childTicketA->id,
                'adult_qty' => 5,
                'child_qty' => 10,
            ]);

        $transaction = Transaction::first();
        $this->assertNotNull($transaction);
        $response->assertRedirect(route('petugas.offline-booking.receipt', $transaction->id));

        // 5 * 20.000 + 10 * 10.000 = 200.000
        $booking = Booking::first();
        $this->assertSame($this->museumA->id, $booking->museum_id);
        $this->assertSame('Pak Hendra', $booking->nama_penanggung_jawab);
        $this->assertSame('SDN 01 Sukasari', $booking->nama_rombongan);
        $this->assertSame(15, (int) $booking->jumlah_anggota);
        $this->assertSame(5, (int) $booking->adult_qty);
        $this->assertSame(10, (int) $booking->child_qty);
        $this->assertSame(200000, (int) $booking->total_price);
        $this->assertTrue($booking->is_rombongan);
        $this->assertTrue($booking->is_offline);

        $this->assertSame(200000, (int) $transaction->total_amount);
        $this->assertSame(15, (int) $transaction->scanned_pax);
    }

    public function test_rombongan_mismatched_member_count_is_rejected(): void
    {
        $response = $this->actingAs($this->petugasA)
            ->post(route('petugas.offline-booking.store'), [
                'booking_type' => 'rombongan',
                'nama_lengkap' => 'Ibu Sari',
                'nama_rombongan' => 'SMPN 2 Bandung',
                'jumlah_anggota' => 10,
                'payment_method' => 'cash',
                'adult_ticket_id' => $this->adultTicketA->id,
                'child_ticket_id' => $this->childTicketA->id,
                'adult_qty' => 4,
                'child_qty' => 3,
            ]);

        $response->assertSessionHasErrors('jumlah_anggota');
        $this->assertDatabaseCount('bookings', 0);
    }
}
