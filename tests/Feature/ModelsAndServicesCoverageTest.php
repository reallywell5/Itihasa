<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\Broadcast;
use App\Models\BroadcastRead;
use App\Models\DailyScanSummary;
use App\Models\Museum;
use App\Models\MuseumGallery;
use App\Models\MuseumSpecialDate;
use App\Models\Payment;
use App\Models\Promo;
use App\Models\Review;
use App\Models\ReviewReport;
use App\Models\SystemNotification;
use App\Models\Ticket;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wishlist;
use App\Services\NotificationService;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class ModelsAndServicesCoverageTest extends TestCase
{
    use RefreshDatabase;

    private function createBaseEntities(): array
    {
        $museum = Museum::create([
            'name' => 'Museum Geologi Bandung',
            'address' => 'Jl. Diponegoro No. 57, Bandung',
            'description' => 'Museum sejarah geologi Nusantara',
            'category' => 'alam',
            'opening_time' => '08:00:00',
            'closing_time' => '16:00:00',
            'status' => 'active',
            'latitude' => -6.9006,
            'longitude' => 107.6215,
            'operational_hours' => [
                'senin' => ['closed' => true, 'sessions' => []],
                'selasa' => ['closed' => false, 'sessions' => [['open' => '08:00', 'close' => '16:00']]],
                'rabu' => ['closed' => false, 'sessions' => [['open' => '08:00', 'close' => '16:00']]],
                'kamis' => ['closed' => false, 'sessions' => [['open' => '08:00', 'close' => '16:00']]],
                'jumat' => ['closed' => false, 'sessions' => [['open' => '08:00', 'close' => '16:00']]],
                'sabtu' => ['closed' => false, 'sessions' => [['open' => '09:00', 'close' => '15:00']]],
                'minggu' => ['closed' => false, 'sessions' => [['open' => '09:00', 'close' => '15:00']]],
            ],
        ]);

        $admin = User::create([
            'name' => 'Admin Museum',
            'email' => 'admin.cov@test.com',
            'password' => bcrypt('Password123!'),
            'role' => 'admin',
            'museum_id' => $museum->id,
        ]);

        $petugas = User::create([
            'name' => 'Petugas Gate',
            'email' => 'petugas.cov@test.com',
            'password' => bcrypt('Password123!'),
            'role' => 'staff',
            'museum_id' => $museum->id,
        ]);

        $visitor = User::create([
            'name' => 'Visitor Test',
            'email' => 'visitor.cov@test.com',
            'password' => bcrypt('Password123!'),
            'role' => 'visitor',
        ]);

        $ticket = Ticket::create([
            'museum_id' => $museum->id,
            'ticket_name' => 'Tiket Umum',
            'price' => 15000,
            'slot' => 50,
        ]);

        return compact('museum', 'admin', 'petugas', 'visitor', 'ticket');
    }

    public function test_museum_model_helpers_schedules_and_relations(): void
    {
        extract($this->createBaseEntities());

        $otherMuseum = Museum::create([
            'name' => 'Museum Gedung Sate',
            'address' => 'Jl. Diponegoro No. 22, Bandung',
            'description' => 'Museum Gedung Sate',
            'category' => 'museum',
            'opening_time' => '08:00:00',
            'closing_time' => '16:00:00',
            'status' => 'renovation',
            'latitude' => -6.9025,
            'longitude' => 107.6188,
            'time_slots' => [
                ['label' => 'Sesi 1', 'time' => '08:00 - 11:00 WIB', 'desc' => 'Pagi'],
            ],
        ]);

        $inactiveMuseum = Museum::create([
            'name' => 'Museum Nonaktif',
            'address' => 'Bandung',
            'description' => 'Tutup sementara',
            'opening_time' => '08:00:00',
            'closing_time' => '16:00:00',
            'status' => 'inactive',
        ]);

        $this->assertNotNull($museum->distanceTo($otherMuseum));
        $this->assertNull($museum->distanceTo($inactiveMuseum));

        $this->assertTrue($museum->isActive());
        $this->assertTrue($otherMuseum->isUnderRenovation());
        $this->assertTrue($inactiveMuseum->isInactive());
        $this->assertEquals(1, Museum::active()->count());

        $this->assertNotEmpty($museum->getTimeSlots());
        $this->assertCount(1, $otherMuseum->getTimeSlots());

        $this->assertCount(2, $museum->users);
        $this->assertNotNull($museum->adminUser);
        $this->assertNotNull($museum->staffUsers);
        $this->assertEquals(15000, $museum->lowestTicketPrice());
        $this->assertCount(7, Museum::dayKeys());
        $this->assertCount(7, Museum::dayLabels());

        // Schedule helpers
        $monday = now()->next('Monday')->toDateString();
        $tuesday = now()->next('Tuesday')->toDateString();

        $this->assertTrue($museum->isClosedOnDate($monday));
        $this->assertFalse($museum->isClosedOnDate($tuesday));
        $this->assertNotEmpty($museum->sessionsForDate($tuesday));
        $this->assertNotNull($museum->operatingBoundsForDate($tuesday));
        $this->assertNull($museum->operatingBoundsForDate($monday));
        $this->assertTrue($museum->isOpenAt($tuesday, '10:00'));
        $this->assertFalse($museum->isOpenAt($tuesday, '20:00'));
        $this->assertFalse($museum->isOpenAt($monday, '10:00'));
        $this->assertNotNull($museum->nextOpening($monday));

        // SpecialDate & Gallery & Wishlist & Review relations
        $special = MuseumSpecialDate::create([
            'museum_id' => $museum->id,
            'date' => $tuesday,
            'is_closed' => true,
            'notes' => 'Perawatan',
        ]);
        $this->assertEquals($museum->id, $special->museum->id);
        $this->assertTrue($museum->isClosedOnDate($tuesday));

        $gallery = MuseumGallery::create([
            'museum_id' => $museum->id,
            'image_path' => 'galleries/sample.jpg',
            'caption' => 'Ruang Fosil',
        ]);
        $this->assertEquals($museum->id, $gallery->museum->id);
        $this->assertStringContainsString('sample.jpg', $gallery->image_url);

        $wishlist = Wishlist::create([
            'user_id' => $visitor->id,
            'museum_id' => $museum->id,
        ]);
        $this->assertEquals($visitor->id, $wishlist->user->id);
        $this->assertEquals($museum->id, $wishlist->museum->id);

        $this->assertEquals(0, $museum->average_rating);
        $this->assertEquals(0, $museum->total_reviews);
        $this->assertInstanceOf(HasMany::class, $museum->transactions());
        $this->assertCount(0, $museum->promos);
        $this->assertCount(1, $museum->specialDates);
    }

    public function test_booking_promo_review_transaction_payment_ticket_models(): void
    {
        extract($this->createBaseEntities());

        $promo = Promo::create([
            'museum_id' => $museum->id,
            'code' => 'HEMAT20',
            'title' => 'Diskon 20%',
            'discount_type' => 'percent',
            'discount_value' => 20,
            'min_total_price' => 20000,
            'max_discount' => 10000,
            'quota' => 5,
            'used_count' => 0,
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'is_active' => true,
        ]);

        $this->assertEquals($museum->id, $promo->museum->id);
        $this->assertCount(0, $promo->bookings);
        $this->assertFalse($promo->isExpired());
        $this->assertTrue($promo->isValid());
        $this->assertEquals(0, $promo->calculateDiscount(10000));
        $this->assertEquals(6000, $promo->calculateDiscount(30000));
        $this->assertEquals(10000, $promo->calculateDiscount(100000));

        $fixedPromo = Promo::create([
            'code' => 'POTONG5K',
            'title' => 'Potongan 5000',
            'discount_type' => 'fixed',
            'discount_value' => 5000,
            'min_total_price' => 0,
            'quota' => 1,
            'used_count' => 1,
            'start_date' => now()->subMonths(3)->toDateString(),
            'end_date' => now()->subMonths(2)->toDateString(),
            'is_active' => true,
        ]);
        $this->assertEquals(5000, $fixedPromo->calculateDiscount(20000));
        $this->assertFalse($fixedPromo->isValid());
        $this->assertEquals(1, $fixedPromo->prunable()->count());
        $this->assertEquals(1, Promo::purgeExpiredOverOneMonth());

        $booking = Booking::create([
            'user_id' => $visitor->id,
            'museum_id' => $museum->id,
            'promo_id' => $promo->id,
            'nama_penanggung_jawab' => 'Visitor Test',
            'jumlah_anggota' => 3,
            'kota_asal' => 'Bandung',
            'no_hp' => '081234567890',
            'visit_date' => now()->addDays(2)->toDateString(),
            'adult_qty' => 1,
            'student_qty' => 1,
            'child_qty' => 1,
            'total_price' => 45000,
            'status' => 'confirmed',
            'reschedule_count' => 0,
            'ticket_summary' => json_encode([
                ['ticket_name' => 'Tiket Umum', 'qty' => 2, 'price' => 15000],
            ]),
        ]);

        $this->assertTrue($booking->isReschedulable());
        $this->assertNull($booking->ticket);
        $this->assertEquals($promo->id, $booking->promo->id);
        $this->assertCount(1, $booking->ticket_items);

        // Fallback ticket_items when ticket_summary is empty
        $booking->ticket_summary = null;
        $this->assertCount(3, $booking->ticket_items);

        // Reschedulable false branches
        $booking->reschedule_count = 1;
        $this->assertFalse($booking->isReschedulable());
        $booking->reschedule_count = 0;
        $booking->visit_date = null;
        $this->assertFalse($booking->isReschedulable());
        $booking->status = 'pending';
        $this->assertFalse($booking->isReschedulable());

        $transaction = Transaction::create([
            'user_id' => $visitor->id,
            'booking_id' => $booking->id,
            'ticket_id' => $ticket->id,
            'invoice_code' => 'ITH-COV-001',
            'subtotal' => 45000,
            'total_amount' => 45000,
            'payment_status' => 'paid',
            'payment_method' => 'qris',
            'qr_code' => 'QR-COV-001',
            'scanned_by' => $petugas->id,
            'scanned_pax' => 0,
        ]);

        $payment = Payment::create([
            'transaction_id' => $transaction->id,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'amount' => 45000,
            'paid_at' => now(),
        ]);

        $this->assertEquals($transaction->id, $payment->transaction->id);
        $this->assertEquals($payment->id, $transaction->payment->id);
        $this->assertNull($transaction->scannedBy);
        $this->assertEquals($museum->id, $ticket->museum->id);
        $this->assertInstanceOf(HasMany::class, $ticket->transactions());
        $this->assertEquals(1, Ticket::available()->count());

        $review = Review::create([
            'user_id' => $visitor->id,
            'museum_id' => $museum->id,
            'booking_id' => $booking->id,
            'rating' => 5,
            'comment' => 'Sangat bagus',
            'photos' => ['reviews/a.jpg', 'https://example.com/b.jpg'],
        ]);
        $this->assertCount(2, $review->photoUrls());
        $this->assertEquals($booking->id, $review->booking->id);

        $report = ReviewReport::create([
            'review_id' => $review->id,
            'user_id' => $admin->id,
            'reason' => 'spam',
        ]);
        $this->assertEquals($review->id, $report->review->id);
        $this->assertEquals($admin->id, $report->user->id);
        $this->assertCount(1, $review->reports);

        // User, AuditLog, DailyScanSummary helpers
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue($petugas->isPetugas());
        $this->assertTrue($visitor->isVisitor());
        $this->assertInstanceOf(HasMany::class, $visitor->tickets());
        $this->assertInstanceOf(HasManyThrough::class, $visitor->transactions());

        $this->actingAs($admin);
        AuditLog::record('test_action', 'desc');
        $audit = AuditLog::latest('id')->first();
        $this->assertEquals($admin->id, $audit->actor->id);

        $summary = DailyScanSummary::create([
            'museum_id' => $museum->id,
            'petugas_user_id' => $petugas->id,
            'date' => now()->toDateString(),
            'total_scans' => 5,
            'valid_count' => 4,
            'failed_count' => 1,
            'total_pax' => 6,
        ]);
        $this->assertEquals($museum->id, $summary->museum->id);
        $this->assertInstanceOf(BelongsTo::class, $summary->petugas());
    }

    public function test_broadcast_and_notification_service_full_flow(): void
    {
        extract($this->createBaseEntities());

        $booking = Booking::create([
            'user_id' => $visitor->id,
            'museum_id' => $museum->id,
            'nama_penanggung_jawab' => 'Visitor Test',
            'jumlah_anggota' => 2,
            'kota_asal' => 'Bandung',
            'no_hp' => '081234567890',
            'visit_date' => now()->addDay()->toDateString(),
            'adult_qty' => 2,
            'total_price' => 30000,
            'status' => 'confirmed',
        ]);

        $transaction = Transaction::create([
            'user_id' => $visitor->id,
            'booking_id' => $booking->id,
            'invoice_code' => 'ITH-NOTIF-01',
            'subtotal' => 30000,
            'total_amount' => 30000,
            'payment_status' => 'paid',
            'payment_method' => 'qris',
            'qr_code' => 'QR-NOTIF-01',
        ]);

        $service = app(NotificationService::class);
        $service->notifyPaymentSuccess($transaction);
        $service->notifyPaymentFailed($transaction, 'Kedaluwarsa');
        $service->notifyTicketValidated($transaction, 2, $petugas);
        $service->notifyBookingCancelled($booking, 'Berubah rencana');

        $broadcast = Broadcast::create([
            'created_by_user_id' => $admin->id,
            'museum_id' => $museum->id,
            'title' => 'Pengumuman Penting',
            'message' => 'Museum buka lebih awal',
            'display_type' => 'banner',
            'urgency' => 'info',
            'target_role' => 'all',
            'is_active' => true,
            'expires_at' => now()->addDay(),
        ]);

        $expiredBroadcast = Broadcast::create([
            'created_by_user_id' => $admin->id,
            'title' => 'Pengumuman Lama',
            'message' => 'Sudah selesai',
            'display_type' => 'popup',
            'urgency' => 'warning',
            'target_role' => 'visitor',
            'is_active' => true,
            'expires_at' => now()->subHour(),
        ]);

        $this->assertTrue($expiredBroadcast->isExpired());
        $this->assertFalse($broadcast->isReadBy($visitor));
        $this->assertGreaterThan(0, $service->syncExpiredBroadcasts());

        $this->assertGreaterThan(0, $service->getUnreadCount($visitor));
        $recent = $service->getRecentNotifications($visitor, 10);
        $this->assertNotEmpty($recent);

        $this->assertCount(1, $service->getActiveBanners($visitor));
        $this->assertCount(0, $service->getActivePopups($visitor));

        $sysNotif = SystemNotification::where('user_id', $visitor->id)->first();
        $this->assertEquals($visitor->id, $sysNotif->user->id);
        $this->assertTrue($service->markAsRead($visitor, 'tx_'.$sysNotif->id));
        $this->assertTrue($service->markAsRead($visitor, 'bc_'.$broadcast->id));
        $this->assertFalse($service->markAsRead($visitor, 'invalid_999'));
        $this->assertTrue($broadcast->isReadBy($visitor));
        $this->assertEquals(1, $broadcast->read_count);

        $read = BroadcastRead::where('broadcast_id', $broadcast->id)->first();
        $this->assertEquals($broadcast->id, $read->broadcast->id);
        $this->assertEquals($visitor->id, $read->user->id);

        $service->markAllAsRead($visitor);
        $this->assertEquals(0, $service->getUnreadCount($visitor));
        $this->assertNotEmpty($service->getCategoryLabel('pembayaran_sukses'));
        $this->assertNotEmpty($service->getCategoryLabel('unknown_cat'));

        // Console commands
        $this->assertEquals(0, Artisan::call('broadcast:deactivate-expired'));
        $this->assertEquals(0, Artisan::call('itihasa:send-visit-reminders'));

        // Edge-case coverage for 100% Model classes (Broadcast, Promo, Review, MuseumGallery)
        $this->assertNotNull(Broadcast::forRole('user')->get());
        $this->assertFalse((new Promo(['end_date' => null]))->isExpired());
        $this->assertSame([], (new Review(['photos' => null]))->photoUrls());
        $this->assertCount(1, (new Review(['photos' => ['storage/reviews/c.jpg']]))->photoUrls());
        $this->assertStringContainsString('default-museum.jpg', (new MuseumGallery(['image_path' => '']))->image_url);
        $this->assertSame('https://example.com/g.jpg', (new MuseumGallery(['image_path' => 'https://example.com/g.jpg']))->image_url);
        $this->assertStringContainsString('storage/galleries/g.jpg', (new MuseumGallery(['image_path' => 'storage/galleries/g.jpg']))->image_url);
    }
}
