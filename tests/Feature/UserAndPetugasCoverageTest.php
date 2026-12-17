<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Museum;
use App\Models\Promo;
use App\Models\Review;
use App\Models\Ticket;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserAndPetugasCoverageTest extends TestCase
{
    use RefreshDatabase;

    private function createFixtures(): array
    {
        $museum = Museum::create([
            'name' => 'Museum Geologi Bandung',
            'address' => 'Jl. Diponegoro No. 57, Bandung',
            'description' => 'Koleksi fosil dan geologi',
            'category' => 'alam',
            'opening_time' => '08:00:00',
            'closing_time' => '17:00:00',
            'status' => 'active',
        ]);

        $ticket = Ticket::create([
            'museum_id' => $museum->id,
            'ticket_name' => 'Tiket Umum',
            'price' => 20000,
            'slot' => 50,
        ]);

        $visitor = User::create([
            'name' => 'Pengunjung Aktif',
            'email' => 'visitor.flow@test.com',
            'password' => bcrypt('Password123'),
            'role' => 'visitor',
        ]);

        $petugas = User::create([
            'name' => 'Petugas Gate',
            'email' => 'staff.flow@test.com',
            'password' => bcrypt('Password123'),
            'role' => 'staff',
            'museum_id' => $museum->id,
        ]);

        return compact('museum', 'ticket', 'visitor', 'petugas');
    }

    public function test_home_search_sorting_and_price_filters(): void
    {
        extract($this->createFixtures());

        $this->get(route('user.home', ['sort' => 'rating', 'price_range' => 'under_25k']))->assertOk();
        $this->get(route('user.home', ['sort' => 'harga_terendah', 'price_range' => '25k_50k']))->assertOk();
        $this->get(route('user.home', ['sort' => 'terpopuler', 'price_range' => 'above_50k']))->assertOk();
        $this->get(route('user.home', ['sort' => 'invalid_sort', 'search' => 'fosil']))->assertOk();

        $this->getJson(route('museums.search', ['q' => '']))->assertOk()->assertExactJson([]);
        $this->getJson(route('museums.search', ['q' => 'fosil']))
            ->assertOk()
            ->assertJsonFragment(['name' => 'Museum Geologi Bandung']);
    }

    public function test_user_booking_promo_quota_reschedule_cancel_payment_and_transaction(): void
    {
        extract($this->createFixtures());

        $promo = Promo::create([
            'museum_id' => $museum->id,
            'code' => 'PROMO10',
            'title' => 'Diskon 10%',
            'discount_type' => 'percent',
            'discount_value' => 10,
            'min_total_price' => 10000,
            'max_discount' => 10000,
            'quota' => 10,
            'used_count' => 0,
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'is_active' => true,
        ]);

        $visitDate = now()->addDays(2)->toDateString();

        // Booking create, quota check, promo check
        $this->actingAs($visitor)->get(route('user.booking', $museum))->assertOk();
        $this->actingAs($visitor)->getJson(route('user.booking.quota', ['museum' => $museum->id, 'visit_date' => $visitDate]))
            ->assertOk()
            ->assertJsonStructure([$ticket->id => ['slot', 'terjual', 'sisa', 'is_closed']]);

        $this->actingAs($visitor)->postJson(route('user.booking.check-promo', $museum), [
            'promo_code' => 'PROMO10',
            'total_price' => 40000,
            'visit_date' => $visitDate,
        ])->assertOk()->assertJson(['valid' => true]);

        $this->actingAs($visitor)->postJson(route('user.booking.check-promo', $museum), [
            'promo_code' => 'TIDAKADA',
            'total_price' => 40000,
            'visit_date' => $visitDate,
        ])->assertStatus(404);

        // Create booking -> payment -> confirm -> transaction & ticket views
        $booking = Booking::create([
            'user_id' => $visitor->id,
            'museum_id' => $museum->id,
            'nama_penanggung_jawab' => 'Pengunjung Aktif',
            'jumlah_anggota' => 2,
            'kota_asal' => 'Bandung',
            'no_hp' => '081234567890',
            'visit_date' => $visitDate,
            'time_slot' => '08:30 - 11:00 WIB',
            'adult_qty' => 2,
            'total_price' => 40000,
            'ticket_summary' => json_encode([
                ['ticket_id' => $ticket->id, 'ticket_name' => 'Tiket Umum', 'qty' => 2, 'price' => 20000],
            ]),
            'status' => 'pending',
        ]);

        $this->actingAs($visitor)->get(route('user.payment', $booking))->assertOk();
        $this->actingAs($visitor)->post(route('user.payment.process', $booking), [
            'payment_method' => 'qris',
        ])->assertRedirect();

        // Calling process again reuses existing pending transaction
        $this->actingAs($visitor)->post(route('user.payment.process', $booking), [
            'payment_method' => 'bank_transfer',
        ])->assertRedirect();

        $transaction = Transaction::where('booking_id', $booking->id)->firstOrFail();
        // Unpaid ticket redirects back to payment page
        $this->actingAs($visitor)->get(route('user.ticket', $transaction))->assertRedirect(route('user.payment.show3', $transaction->id));
        $this->actingAs($visitor)->get(route('user.payment.show3', $transaction))->assertOk();
        $this->actingAs($visitor)->post(route('user.payment.confirm', $transaction))->assertRedirect();

        // Confirming again & processing paid booking redirect to transaction show
        $this->actingAs($visitor)->post(route('user.payment.confirm', $transaction))->assertRedirect(route('user.transaction.show', $transaction->id));
        $this->actingAs($visitor)->post(route('user.payment.process', $booking), [
            'payment_method' => 'qris',
        ])->assertRedirect(route('user.transaction.show', $transaction->id));

        $this->actingAs($visitor)->get(route('user.transaction.show', $transaction))->assertOk();
        $this->actingAs($visitor)->get(route('user.ticket', $transaction))->assertOk();

        // Reschedule confirmed booking
        $booking->update(['status' => 'confirmed']);
        $newDate = now()->addDays(4)->toDateString();
        $this->actingAs($visitor)->post(route('bookings.reschedule', $booking), [
            'new_visit_date' => $newDate,
            'new_time_slot' => '11:30 - 14:00 WIB',
        ])->assertRedirect();
        $this->assertEquals($newDate, $booking->fresh()->visit_date);

        // Cancel booking
        $this->actingAs($visitor)->post(route('bookings.cancel', $booking), [
            'cancellation_reason' => 'Berhalangan hadir',
        ])->assertRedirect(route('user.profile'));
        $this->assertEquals('cancelled', $booking->fresh()->status);
    }

    public function test_user_profile_wishlist_review_update_and_report(): void
    {
        extract($this->createFixtures());

        // Profile edit & update
        $this->actingAs($visitor)->get(route('user.profile.edit'))->assertOk();
        $this->actingAs($visitor)->put(route('user.profile.update'), [
            'name' => 'Pengunjung Diubah',
            'email' => $visitor->email,
            'phone' => '081234567899',
        ])->assertRedirect();

        // Wishlist index, store, AJAX toggle, destroy
        $this->actingAs($visitor)->get(route('user.wishlist'))->assertOk();
        $this->actingAs($visitor)->postJson(route('user.wishlist.store', $museum))->assertOk()->assertJson(['wishlisted' => true]);
        $this->actingAs($visitor)->postJson(route('user.wishlist.store', $museum))->assertOk()->assertJson(['wishlisted' => false]);
        $this->actingAs($visitor)->post(route('user.wishlist.store', $museum))->assertRedirect();
        $wishlist = Wishlist::where('user_id', $visitor->id)->where('museum_id', $museum->id)->firstOrFail();
        $this->actingAs($visitor)->delete(route('user.wishlist.destroy', $wishlist))->assertRedirect();

        // Review update & ReviewReport store
        $booking = Booking::create([
            'user_id' => $visitor->id,
            'museum_id' => $museum->id,
            'nama_penanggung_jawab' => 'Pengunjung Diubah',
            'jumlah_anggota' => 1,
            'kota_asal' => 'Bandung',
            'no_hp' => '081234567899',
            'visit_date' => now()->toDateString(),
            'adult_qty' => 1,
            'total_price' => 20000,
            'status' => 'confirmed',
        ]);

        $review = Review::create([
            'user_id' => $visitor->id,
            'museum_id' => $museum->id,
            'booking_id' => $booking->id,
            'rating' => 4,
            'comment' => 'Ulasan awal',
        ]);

        $this->actingAs($visitor)->put(route('reviews.update', $review), [
            'rating' => 5,
            'comment' => 'Ulasan diperbarui sangat bagus',
            'delete_photos' => 1,
        ])->assertRedirect();

        // Reporting own review is blocked
        $this->actingAs($visitor)->post(route('reviews.report', $review), [
            'reason' => 'spam',
        ])->assertRedirect();

        $otherUser = User::create([
            'name' => 'Pelapor Ulasan',
            'email' => 'reporter@test.com',
            'password' => bcrypt('Password123'),
            'role' => 'visitor',
        ]);

        $this->actingAs($otherUser)->post(route('reviews.report', $review), [
            'reason' => 'spam',
            'details' => 'Terindikasi spam',
        ])->assertRedirect();

        // Duplicate report is blocked
        $this->actingAs($otherUser)->post(route('reviews.report', $review), [
            'reason' => 'spam',
        ])->assertRedirect();
    }

    public function test_petugas_dashboard_pengunjung_profile_qrcodes_and_scan_flows(): void
    {
        extract($this->createFixtures());

        $booking = Booking::create([
            'user_id' => $visitor->id,
            'museum_id' => $museum->id,
            'nama_penanggung_jawab' => 'Tamu Gate',
            'jumlah_anggota' => 2,
            'kota_asal' => 'Bandung',
            'no_hp' => '081234567890',
            'visit_date' => now()->toDateString(),
            'adult_qty' => 2,
            'total_price' => 40000,
            'status' => 'confirmed',
        ]);

        $transaction = Transaction::create([
            'user_id' => $visitor->id,
            'booking_id' => $booking->id,
            'invoice_code' => 'ITH-PET-001',
            'subtotal' => 40000,
            'total_amount' => 40000,
            'payment_status' => 'paid',
            'payment_method' => 'qris',
            'qr_code' => 'QR-PET-001',
            'scanned_pax' => 0,
        ]);

        // Petugas Dashboard, Pengunjung, Profile, QRCode, Scan, Riwayat, Offline Receipt
        $this->get(route('petugas.dashboard'))->assertRedirect(route('login'));
        $this->actingAs($petugas)->get(route('petugas.dashboard'))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.offline-booking.receipt', $transaction))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.pengunjung'))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.profil'))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.profil.edit'))->assertRedirect();
        $this->actingAs($petugas)->put(route('petugas.profil.update'), [
            'name' => 'Petugas Gate Updated',
            'email' => $petugas->email,
        ])->assertRedirect();

        $this->actingAs($petugas)->get(route('petugas.qrcodes.index', ['search' => 'ITH-PET']))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.qrcodes.show', $transaction))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.qrcodes.scan'))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.riwayat'))->assertOk();

        // Validate QR: invalid -> valid -> already used
        $this->actingAs($petugas)->post(route('petugas.qrcodes.validate'), [
            'qr_code' => 'QR-INVALID-999',
        ])->assertRedirect();

        $this->actingAs($petugas)->post(route('petugas.qrcodes.validate'), [
            'qr_code' => 'QR-PET-001',
        ])->assertRedirect();

        $this->actingAs($petugas)->post(route('petugas.qrcodes.validate'), [
            'qr_code' => 'QR-PET-001',
        ])->assertRedirect();
    }
}
