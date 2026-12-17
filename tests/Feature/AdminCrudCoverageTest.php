<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Broadcast;
use App\Models\Museum;
use App\Models\MuseumGallery;
use App\Models\MuseumSpecialDate;
use App\Models\Payment;
use App\Models\Promo;
use App\Models\Review;
use App\Models\ReviewReport;
use App\Models\Ticket;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudCoverageTest extends TestCase
{
    use RefreshDatabase;

    private function createAdminFixtures(): array
    {
        $museum = Museum::create([
            'name' => 'Museum Konferensi Asia Afrika',
            'address' => 'Jl. Asia Afrika No. 65, Bandung',
            'description' => 'Museum bersejarah di Bandung',
            'category' => 'museum',
            'opening_time' => '08:00:00',
            'closing_time' => '16:00:00',
            'status' => 'active',
        ]);

        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin.crud@test.com',
            'password' => bcrypt('Password123!'),
            'role' => 'super_admin',
        ]);

        $admin = User::create([
            'name' => 'Admin Museum',
            'email' => 'admin.crud@test.com',
            'password' => bcrypt('Password123!'),
            'role' => 'admin',
            'museum_id' => $museum->id,
        ]);

        $visitor = User::create([
            'name' => 'Visitor Crud',
            'email' => 'visitor.crud@test.com',
            'password' => bcrypt('Password123!'),
            'role' => 'visitor',
        ]);

        $ticket = Ticket::create([
            'museum_id' => $museum->id,
            'ticket_name' => 'Tiket Umum',
            'price' => 15000,
            'slot' => 100,
        ]);

        return compact('museum', 'superAdmin', 'admin', 'visitor', 'ticket');
    }

    public function test_super_admin_museum_and_user_crud(): void
    {
        Storage::fake('public');
        extract($this->createAdminFixtures());

        // Museum CRUD
        $this->actingAs($superAdmin)->get(route('museums.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('museums.create'))->assertOk();

        $operationalHours = [
            'senin' => ['closed' => false, 'sessions' => [['open' => '08:00', 'close' => '16:00']]],
            'selasa' => ['closed' => false, 'sessions' => [['open' => '08:00', 'close' => '16:00']]],
            'rabu' => ['closed' => false, 'sessions' => [['open' => '08:00', 'close' => '16:00']]],
            'kamis' => ['closed' => false, 'sessions' => [['open' => '08:00', 'close' => '16:00']]],
            'jumat' => ['closed' => false, 'sessions' => [['open' => '08:00', 'close' => '16:00']]],
            'sabtu' => ['closed' => false, 'sessions' => [['open' => '09:00', 'close' => '15:00']]],
            'minggu' => ['closed' => true, 'sessions' => []],
        ];

        $this->actingAs($superAdmin)->post(route('museums.store'), [
            'name' => 'Museum Baru Nusantara',
            'category' => 'budaya',
            'status' => 'active',
            'address' => 'Jl. Merdeka No. 1, Bandung',
            'latitude' => -6.91,
            'longitude' => 107.61,
            'description' => 'Deskripsi museum baru',
            'opening_time' => '08:00',
            'closing_time' => '17:00',
            'operational_hours' => $operationalHours,
            'facilities' => ['Parkir', 'Mushola'],
            'image' => UploadedFile::fake()->image('museum.jpg'),
        ])->assertRedirect(route('museums.index'));

        $created = Museum::where('name', 'Museum Baru Nusantara')->firstOrFail();
        $this->actingAs($superAdmin)->get(route('museums.show', $created))->assertRedirect();
        $this->actingAs($superAdmin)->get(route('museums.edit', $created))->assertOk();

        $this->actingAs($superAdmin)->put(route('museums.update', $created), [
            'name' => 'Museum Baru Updated',
            'category' => 'seni',
            'status' => 'active',
            'address' => 'Jl. Merdeka No. 2, Bandung',
            'description' => 'Deskripsi diperbarui',
            'opening_time' => '09:00',
            'closing_time' => '16:00',
            'operational_hours' => $operationalHours,
        ])->assertRedirect(route('museums.index'));

        $this->actingAs($superAdmin)->post(route('admin.museums.status', $created), [
            'status' => 'renovation',
        ])->assertRedirect();

        $this->actingAs($superAdmin)->delete(route('museums.destroy', $created))
            ->assertRedirect(route('museums.index'));

        // User CRUD
        $this->actingAs($superAdmin)->get(route('users.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('users.create'))->assertOk();

        $this->actingAs($superAdmin)->post(route('users.store'), [
            'name' => 'Pengguna Baru',
            'email' => 'newuser.crud@test.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'role' => 'admin',
            'museum_id' => $museum->id,
        ])->assertRedirect(route('users.index'));

        $createdUser = User::where('email', 'newuser.crud@test.com')->firstOrFail();
        $this->actingAs($superAdmin)->get(route('users.edit', $createdUser))->assertOk();

        $this->actingAs($superAdmin)->put(route('users.update', $createdUser), [
            'name' => 'Pengguna Diubah',
            'email' => 'newuser.crud@test.com',
            'role' => 'staff',
            'museum_id' => $museum->id,
        ])->assertRedirect(route('users.index'));

        $this->actingAs($superAdmin)->delete(route('users.destroy', $createdUser))
            ->assertRedirect(route('users.index'));
    }

    public function test_admin_ticket_gallery_and_petugas_crud(): void
    {
        Storage::fake('public');
        extract($this->createAdminFixtures());

        // Ticket CRUD
        $this->actingAs($admin)->get(route('tickets.index'))->assertOk();
        $this->actingAs($admin)->get(route('tickets.create'))->assertOk();

        $this->actingAs($admin)->post(route('tickets.store'), [
            'ticket_name' => 'Tiket Pelajar',
            'price' => 5000,
            'slot' => 80,
        ])->assertRedirect(route('tickets.index'));

        $createdTicket = Ticket::where('ticket_name', 'Tiket Pelajar')->firstOrFail();
        $this->actingAs($admin)->get(route('tickets.edit', $createdTicket))->assertOk();
        $this->actingAs($admin)->put(route('tickets.update', $createdTicket), [
            'ticket_name' => 'Tiket Mahasiswa',
            'price' => 7500,
            'slot' => 60,
        ])->assertRedirect(route('tickets.index'));
        $this->actingAs($admin)->delete(route('tickets.destroy', $createdTicket))
            ->assertRedirect(route('tickets.index'));

        // Gallery CRUD
        $this->actingAs($admin)->get(route('galleries.index'))->assertOk();
        $this->actingAs($admin)->get(route('galleries.create'))->assertOk();
        $this->actingAs($admin)->post(route('galleries.store'), [
            'image' => UploadedFile::fake()->image('galeri.jpg'),
            'caption' => 'Ruang Utama',
        ])->assertRedirect(route('galleries.index'));

        $gallery = MuseumGallery::latest('id')->firstOrFail();
        $this->actingAs($admin)->delete(route('galleries.destroy', $gallery))
            ->assertRedirect(route('galleries.index'));

        // Petugas CRUD
        $this->actingAs($admin)->get(route('admin.petugas.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.petugas.create'))->assertOk();
        $this->actingAs($admin)->post(route('admin.petugas.store'), [
            'name' => 'Petugas Satu',
            'email' => 'petugas.satu@test.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])->assertRedirect(route('admin.petugas.index'));

        $petugas = User::where('email', 'petugas.satu@test.com')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.petugas.edit', $petugas))->assertOk();
        $this->actingAs($admin)->put(route('admin.petugas.update', $petugas), [
            'name' => 'Petugas Satu Updated',
            'email' => 'petugas.satu@test.com',
        ])->assertRedirect(route('admin.petugas.index'));
        $this->actingAs($admin)->delete(route('admin.petugas.destroy', $petugas))
            ->assertRedirect(route('admin.petugas.index'));
    }

    public function test_admin_payment_review_broadcast_and_transaction_pos(): void
    {
        extract($this->createAdminFixtures());

        $booking = Booking::create([
            'user_id' => $visitor->id,
            'museum_id' => $museum->id,
            'nama_penanggung_jawab' => 'Visitor Crud',
            'jumlah_anggota' => 2,
            'kota_asal' => 'Bandung',
            'no_hp' => '081234567890',
            'visit_date' => now()->toDateString(),
            'adult_qty' => 2,
            'total_price' => 30000,
            'status' => 'confirmed',
        ]);

        $transaction = Transaction::create([
            'user_id' => $visitor->id,
            'booking_id' => $booking->id,
            'invoice_code' => 'ITH-ADM-01',
            'subtotal' => 30000,
            'total_amount' => 30000,
            'payment_status' => 'paid',
            'payment_method' => 'qris',
            'qr_code' => 'QR-ADM-01',
        ]);

        $payment = Payment::create([
            'transaction_id' => $transaction->id,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'amount' => 30000,
            'paid_at' => now(),
        ]);

        // PaymentWebController
        $this->actingAs($admin)->get(route('payments.index'))->assertOk();
        $this->actingAs($admin)->get(route('payments.show', $payment))->assertOk();
        $this->actingAs($superAdmin)->get(route('payments.index'))->assertOk();

        // ReviewWebController
        $review = Review::create([
            'user_id' => $visitor->id,
            'museum_id' => $museum->id,
            'booking_id' => $booking->id,
            'rating' => 4,
            'comment' => 'Bagus dan edukatif',
        ]);
        ReviewReport::create([
            'review_id' => $review->id,
            'user_id' => $superAdmin->id,
            'reason' => 'spam',
        ]);

        $this->actingAs($admin)->get(route('admin.reviews.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.reviews.index'))->assertOk();
        $this->actingAs($admin)->post(route('admin.reviews.reply', $review), [
            'admin_reply' => 'Terima kasih atas kunjungannya!',
        ])->assertRedirect();
        $this->actingAs($admin)->delete(route('admin.reviews.reply.destroy', $review))->assertRedirect();
        $this->actingAs($admin)->post(route('admin.reviews.toggle-hide', $review))->assertRedirect();
        $this->actingAs($admin)->post(route('admin.reviews.dismiss-reports', $review))->assertRedirect();
        $this->actingAs($admin)->delete(route('admin.reviews.destroy', $review))->assertRedirect();

        // BroadcastController
        $this->actingAs($admin)->get(route('admin.broadcasts.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.broadcasts.create'))->assertOk();
        $this->actingAs($admin)->post(route('admin.broadcasts.store'), [
            'title' => 'Info Museum',
            'message' => 'Buka pukul 08:00',
            'urgency' => 'info',
            'target_role' => 'visitor',
            'display_type' => 'banner',
            'is_active' => 1,
        ])->assertRedirect(route('admin.broadcasts.index'));

        $broadcast = Broadcast::latest('id')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.broadcasts.edit', $broadcast))->assertOk();
        $this->actingAs($admin)->put(route('admin.broadcasts.update', $broadcast), [
            'title' => 'Info Museum Updated',
            'message' => 'Buka pukul 09:00',
            'urgency' => 'warning',
            'target_role' => 'visitor',
            'display_type' => 'popup',
            'is_active' => 1,
        ])->assertRedirect(route('admin.broadcasts.index'));
        $this->actingAs($admin)->post(route('admin.broadcasts.toggle', $broadcast))->assertRedirect();
        $this->actingAs($admin)->delete(route('admin.broadcasts.destroy', $broadcast))
            ->assertRedirect(route('admin.broadcasts.index'));

        // TransactionWebController (rekap daily/weekly/monthly/yearly 1-year limit, print, CSV stream & POS)
        $this->actingAs($admin)->get(route('admin.transactions.rekap', ['period' => 'invalid']))->assertOk()->assertSee('Rekap Kas Museum');
        $this->actingAs($admin)->get(route('admin.transactions.rekap', ['period' => 'weekly', 'date' => now()->toDateString()]))->assertOk();
        $this->actingAs($admin)->get(route('admin.transactions.rekap', ['period' => 'monthly', 'month' => now()->format('Y-m')]))->assertOk();
        $this->actingAs($admin)->get(route('admin.transactions.rekap', ['period' => 'yearly', 'year' => 2020]))
            ->assertOk()
            ->assertSee('Tahun '.now()->year)
            ->assertSee('Batas Rekap 1 Tahun');
        $this->actingAs($admin)->get(route('admin.transactions.rekap.print', ['period' => 'yearly']))->assertOk();
        $csvResponse = $this->actingAs($admin)->get(route('admin.transactions.export', ['period' => 'daily', 'date' => now()->toDateString()]));
        $csvResponse->assertOk();
        $csvContent = $csvResponse->streamedContent();
        $this->assertStringContainsString('ITH-ADM-01', $csvContent);

        $this->actingAs($admin)->post(route('admin.transactions.pos'), [
            'ticket_id' => $ticket->id,
            'qty' => 2,
            'nama_penanggung_jawab' => 'Walk-in Guest',
            'payment_method' => 'cash',
        ])->assertRedirect();

        // SpecialDateController (index & destroy) + MuseumProfileController (edit)
        $this->actingAs($admin)->get(route('admin.special-dates.index'))->assertOk();
        $specialDate = MuseumSpecialDate::create([
            'museum_id' => $museum->id,
            'date' => now()->addDays(5)->toDateString(),
            'is_closed' => true,
            'notes' => 'Renovasi',
        ]);
        $this->actingAs($admin)->delete(route('admin.special-dates.destroy', $specialDate))
            ->assertRedirect(route('admin.special-dates.index'));
        $this->actingAs($admin)->get(route('admin.museum.profile.edit'))->assertOk();

        // PromoController (toggle & destroy)
        $promo = Promo::create([
            'museum_id' => $museum->id,
            'code' => 'TOGGLE10',
            'title' => 'Promo Toggle',
            'discount_type' => 'percent',
            'discount_value' => 10,
            'min_total_price' => 0,
            'quota' => 10,
            'used_count' => 0,
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'is_active' => true,
        ]);
        $this->actingAs($admin)->post(route('admin.promos.toggle', $promo))->assertRedirect();
        $this->actingAs($admin)->delete(route('admin.promos.destroy', $promo))->assertRedirect();
    }
}
