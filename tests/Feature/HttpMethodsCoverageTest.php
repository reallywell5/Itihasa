<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\Broadcast;
use App\Models\Museum;
use App\Models\MuseumSpecialDate;
use App\Models\Payment;
use App\Models\Promo;
use App\Models\Review;
use App\Models\Ticket;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HttpMethodsCoverageTest extends TestCase
{
    use RefreshDatabase;

    private function seedBase(): array
    {
        $museum = Museum::create([
            'name' => 'Museum Geologi Edge',
            'address' => 'Jl. Diponegoro No. 57, Bandung',
            'description' => 'Museum sejarah geologi',
            'category' => 'alam',
            'opening_time' => '08:00:00',
            'closing_time' => '17:00:00',
            'status' => 'active',
        ]);

        $otherMuseum = Museum::create([
            'name' => 'Museum Barli Edge',
            'address' => 'Jl. Prof. Dr. Sutami, Bandung',
            'description' => 'Museum seni lukis',
            'category' => 'seni',
            'opening_time' => '08:00:00',
            'closing_time' => '17:00:00',
            'status' => 'active',
        ]);

        $superAdmin = User::create([
            'name' => 'Super Admin Edge',
            'email' => 'sa.edge@test.com',
            'password' => bcrypt('Password123!'),
            'role' => 'super_admin',
        ]);

        $admin = User::create([
            'name' => 'Admin Edge',
            'email' => 'admin.edge@test.com',
            'password' => bcrypt('Password123!'),
            'role' => 'admin',
            'museum_id' => $museum->id,
        ]);

        $orphanAdmin = User::create([
            'name' => 'Orphan Admin',
            'email' => 'orphan.edge@test.com',
            'password' => bcrypt('Password123!'),
            'role' => 'admin',
            'museum_id' => null,
        ]);

        $petugas = User::create([
            'name' => 'Petugas Edge',
            'email' => 'staff.edge@test.com',
            'password' => bcrypt('Password123!'),
            'role' => 'staff',
            'museum_id' => $museum->id,
        ]);

        $visitor = User::create([
            'name' => 'Visitor Edge',
            'email' => 'visitor.edge@test.com',
            'password' => bcrypt('Password123!'),
            'role' => 'visitor',
        ]);

        $ticket = Ticket::create([
            'museum_id' => $museum->id,
            'ticket_name' => 'Tiket Dewasa',
            'price' => 20000,
            'slot' => 50,
        ]);

        return compact('museum', 'otherMuseum', 'superAdmin', 'admin', 'orphanAdmin', 'petugas', 'visitor', 'ticket');
    }

    public function test_admin_controllers_edge_cases_and_filters(): void
    {
        Storage::fake('public');
        extract($this->seedBase());

        // BroadcastController: toggle expired inactive broadcast & show
        $expiredBroadcast = Broadcast::create([
            'created_by_user_id' => $admin->id,
            'museum_id' => $museum->id,
            'title' => 'Expired BC',
            'message' => 'Sudah lewat',
            'urgency' => 'info',
            'target_role' => 'visitor',
            'display_type' => 'banner',
            'is_active' => false,
            'expires_at' => now()->subDay(),
        ]);
        $this->actingAs($admin)->get(route('admin.broadcasts.show', $expiredBroadcast))->assertOk();
        $this->actingAs($admin)->post(route('admin.broadcasts.toggle', $expiredBroadcast))->assertRedirect();

        // PromoController: duplicate code on store/update + toggle expired inactive promo
        $promo1 = Promo::create([
            'museum_id' => $museum->id,
            'code' => 'DUP10',
            'title' => 'Promo Satu',
            'discount_type' => 'percent',
            'discount_value' => 10,
            'min_total_price' => 0,
            'quota' => 10,
            'used_count' => 0,
            'start_date' => now()->subDays(5)->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'is_active' => true,
        ]);
        $promo2 = Promo::create([
            'museum_id' => $museum->id,
            'code' => 'EXP20',
            'title' => 'Promo Expired',
            'discount_type' => 'percent',
            'discount_value' => 20,
            'min_total_price' => 0,
            'quota' => 10,
            'used_count' => 0,
            'start_date' => now()->subDays(10)->toDateString(),
            'end_date' => now()->subDay()->toDateString(),
            'is_active' => false,
        ]);
        $this->actingAs($admin)->post(route('admin.promos.store'), [
            'code' => 'DUP10',
            'title' => 'Duplikat',
            'discount_type' => 'percent',
            'discount_value' => 10,
            'quota' => 5,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
        ])->assertSessionHasErrors('code');
        $this->actingAs($admin)->put(route('admin.promos.update', $promo2), [
            'code' => 'DUP10',
            'title' => 'Duplikat Update',
            'discount_type' => 'percent',
            'discount_value' => 10,
            'quota' => 5,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
        ])->assertSessionHasErrors('code');
        $this->actingAs($admin)->post(route('admin.promos.toggle', $promo2))
            ->assertRedirect(route('admin.promos.edit', $promo2->id));

        // TicketWebController: orphan admin create/store + search index
        $this->actingAs($orphanAdmin)->get(route('tickets.create'))->assertRedirect(route('tickets.index'));
        $this->actingAs($orphanAdmin)->post(route('tickets.store'), [
            'ticket_name' => 'Tiket Test',
            'price' => 10000,
            'slot' => 10,
        ])->assertRedirect(route('tickets.index'));
        $this->actingAs($admin)->get(route('tickets.index', ['search' => 'Dewasa']))->assertOk();

        // GalleryWebController: super admin create/store + orphan admin create/store
        $this->actingAs($superAdmin)->get(route('galleries.create'))->assertOk();
        $this->actingAs($superAdmin)->post(route('galleries.store'), [
            'museum_id' => $museum->id,
            'image' => UploadedFile::fake()->image('sa-gal.jpg'),
            'caption' => 'SA Gallery',
        ])->assertRedirect(route('galleries.index'));
        $this->actingAs($orphanAdmin)->get(route('galleries.create'))->assertRedirect(route('galleries.index'));
        $this->actingAs($orphanAdmin)->post(route('galleries.store'), [
            'image' => UploadedFile::fake()->image('orphan-gal.jpg'),
        ])->assertRedirect(route('galleries.index'));

        // AuditLogController: index with action & search filters
        $this->actingAs($superAdmin);
        AuditLog::record('update_user', 'Memperbarui pengguna test');
        $this->actingAs($superAdmin)->get(route('admin.audit-logs.index', [
            'action' => 'update_user',
            'search' => 'pengguna',
        ]))->assertOk();

        // PetugasController: superAdmin index + search + update with museum_id & password
        $this->actingAs($superAdmin)->get(route('admin.petugas.index', ['search' => 'Petugas']))->assertOk();
        $this->actingAs($superAdmin)->put(route('admin.petugas.update', $petugas), [
            'name' => 'Petugas Edge SA',
            'email' => $petugas->email,
            'museum_id' => $museum->id,
            'password' => 'NewPass123!',
            'password_confirmation' => 'NewPass123!',
        ])->assertRedirect(route('admin.petugas.index'));

        // UserWebController: index with role/search + update password + destroy self blocked
        $this->actingAs($superAdmin)->get(route('users.index', ['role' => 'admin', 'search' => 'Admin']))->assertOk();
        $this->actingAs($superAdmin)->post(route('users.store'), [
            'name' => 'Visitor Baru',
            'email' => 'vis.edge.new@test.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'role' => 'super_admin',
        ])->assertRedirect(route('users.index'));
        $this->actingAs($superAdmin)->put(route('users.update', $admin), [
            'name' => 'Admin Edge Updated',
            'email' => $admin->email,
            'role' => 'admin',
            'museum_id' => $museum->id,
            'password' => 'NewAdminPass123',
            'password_confirmation' => 'NewAdminPass123',
        ])->assertRedirect(route('users.index'));
        $this->actingAs($superAdmin)->delete(route('users.destroy', $superAdmin))
            ->assertRedirect(route('users.index'));

        // MuseumProfileController: superAdmin & orphanAdmin edit
        $this->actingAs($superAdmin)->get(route('admin.museum.profile.edit'))->assertOk();
        $this->actingAs($orphanAdmin)->get(route('admin.museum.profile.edit'))->assertStatus(404);

        // MuseumWebController: admin index + search/category + update with image replacement
        $museum->update(['image' => UploadedFile::fake()->image('old.jpg')->store('museums', 'public')]);
        $this->actingAs($admin)->get(route('museums.index', ['search' => 'Geologi', 'category' => 'alam']))->assertOk();
        $operationalHours = [
            'senin' => ['closed' => false, 'sessions' => [['open' => '08:00', 'close' => '16:00']]],
            'selasa' => ['closed' => false, 'sessions' => [['open' => '08:00', 'close' => '16:00']]],
            'rabu' => ['closed' => false, 'sessions' => [['open' => '08:00', 'close' => '16:00']]],
            'kamis' => ['closed' => false, 'sessions' => [['open' => '08:00', 'close' => '16:00']]],
            'jumat' => ['closed' => false, 'sessions' => [['open' => '08:00', 'close' => '16:00']]],
            'sabtu' => ['closed' => false, 'sessions' => [['open' => '09:00', 'close' => '15:00']]],
            'minggu' => ['closed' => true, 'sessions' => []],
        ];
        $this->actingAs($superAdmin)->put(route('museums.update', $museum), [
            'name' => $museum->name,
            'category' => 'alam',
            'status' => 'active',
            'address' => $museum->address,
            'description' => $museum->description,
            'opening_time' => '08:00',
            'closing_time' => '17:00',
            'operational_hours' => $operationalHours,
            'image' => UploadedFile::fake()->image('new.jpg'),
        ])->assertRedirect(route('museums.index'));

        // PaymentWebController: index with search & status
        $this->actingAs($admin)->get(route('payments.index', ['search' => 'qris', 'status' => 'paid']))->assertOk();

        // ScheduleController: superAdmin & tomorrow filter
        $this->actingAs($superAdmin)->get(route('admin.schedules.index', ['filter' => 'tomorrow']))->assertOk();
        $this->actingAs($admin)->get(route('admin.schedules.index', ['date' => now()->addDays(2)->toDateString()]))->assertOk();

        // DashboardWebController: all date range periods
        foreach (['today', 'week', 'month'] as $period) {
            $this->actingAs($superAdmin)->get(route('admin.dashboard', ['period' => $period]))->assertOk();
        }
        $this->actingAs($superAdmin)->get(route('admin.dashboard', [
            'period' => 'custom',
            'start_date' => now()->subDays(7)->toDateString(),
            'end_date' => now()->toDateString(),
        ]))->assertOk();
    }

    public function test_auth_petugas_and_user_controllers_edge_cases(): void
    {
        extract($this->seedBase());

        // PetugasMiddleware: visitor gets 403 on petugas routes
        $this->actingAs($visitor)->get(route('petugas.dashboard'))->assertStatus(403);

        // AuthController: rate limiting after 5 failed attempts
        $this->post(route('logout'));
        for ($i = 0; $i < 6; $i++) {
            $this->post(route('login.process'), [
                'email' => 'ratelimit@test.com',
                'password' => 'wrongpass',
            ])->assertSessionHasErrors('email');
        }

        // GoogleAuthController: resolveRedirectUri fallback when config empty
        config(['services.google.redirect' => '']);
        $this->get(route('auth.google'))->assertRedirect();

        // OfflineBookingController: Pelajar + Anak tickets + cross-museum receipt 403
        $studentTicket = Ticket::create(['museum_id' => $museum->id, 'ticket_name' => 'Tiket Pelajar', 'price' => 10000, 'slot' => 50]);
        $childTicket = Ticket::create(['museum_id' => $museum->id, 'ticket_name' => 'Tiket Anak', 'price' => 5000, 'slot' => 50]);
        $this->actingAs($petugas)->post(route('petugas.offline-booking.store'), [
            'visitor_type' => 'individu',
            'nama_penanggung_jawab' => 'Keluarga Test',
            'payment_method' => 'cash',
            'tickets' => [
                $studentTicket->id => 1,
                $childTicket->id => 1,
            ],
        ])->assertRedirect();

        $otherBooking = Booking::create([
            'user_id' => $visitor->id,
            'museum_id' => $otherMuseum->id,
            'nama_penanggung_jawab' => 'Other Guest',
            'jumlah_anggota' => 1,
            'kota_asal' => 'Bandung',
            'no_hp' => '081234567890',
            'visit_date' => now()->toDateString(),
            'adult_qty' => 1,
            'total_price' => 15000,
            'status' => 'confirmed',
        ]);
        $otherTx = Transaction::create([
            'booking_id' => $otherBooking->id,
            'invoice_code' => 'ITH-OTHER-01',
            'subtotal' => 15000,
            'total_amount' => 15000,
            'payment_status' => 'paid',
            'payment_method' => 'cash',
        ]);
        $this->actingAs($petugas)->get(route('petugas.offline-booking.receipt', $otherTx))->assertStatus(403);

        // QRCodeController: index with status & date filters
        $this->actingAs($petugas)->get(route('petugas.qrcodes.index', ['status' => 'used', 'date' => now()->toDateString()]))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.qrcodes.index', ['status' => 'active']))->assertOk();

        // UserProfileController: tabs, password update, wrong password destroy
        foreach (['tiket', 'paspor', 'ulasan', 'favorit'] as $tab) {
            $this->actingAs($visitor)->get(route('user.profile', ['tab' => $tab]))->assertOk();
        }
        $this->actingAs($visitor)->put(route('user.profile.update'), [
            'name' => 'Visitor Edge',
            'email' => $visitor->email,
            'current_password' => 'Password123!',
            'password' => 'NewVisitor123!',
            'password_confirmation' => 'NewVisitor123!',
        ])->assertRedirect();
        $this->actingAs($visitor)->delete(route('user.profile.destroy'), [
            'current_password' => 'SalahPassword!',
        ])->assertRedirect();

        // PaymentController: expired show3 + failed/expired confirm
        $booking = Booking::create([
            'user_id' => $visitor->id,
            'museum_id' => $museum->id,
            'nama_penanggung_jawab' => 'Visitor Edge',
            'jumlah_anggota' => 1,
            'kota_asal' => 'Bandung',
            'no_hp' => '081234567890',
            'visit_date' => now()->addDays(3)->toDateString(),
            'adult_qty' => 1,
            'total_price' => 20000,
            'ticket_summary' => json_encode([
                ['ticket_id' => $ticket->id, 'ticket_name' => 'Tiket Dewasa', 'qty' => 1, 'price' => 20000],
            ]),
            'status' => 'pending',
        ]);
        $expiredTx = Transaction::create([
            'booking_id' => $booking->id,
            'invoice_code' => 'ITH-EXP-01',
            'subtotal' => 20000,
            'total_amount' => 20000,
            'payment_status' => 'pending',
            'payment_method' => 'qris',
            'expired_at' => now()->subMinute(),
        ]);
        $this->actingAs($visitor)->post(route('user.payment.confirm', $expiredTx))->assertRedirect();
        // Now it's failed; confirm again hits failed branch
        $this->actingAs($visitor)->post(route('user.payment.confirm', $expiredTx))->assertRedirect();

        $expiredTx2 = Transaction::create([
            'booking_id' => $booking->id,
            'invoice_code' => 'ITH-EXP-02',
            'subtotal' => 20000,
            'total_amount' => 20000,
            'payment_status' => 'pending',
            'payment_method' => 'qris',
            'expired_at' => now()->subMinute(),
        ]);
        $this->actingAs($visitor)->get(route('user.payment.show3', $expiredTx2))->assertRedirect(route('user.home'));

        // BookingController: checkPromo invalid/expired/min_purchase + reschedule closed date + cancel edge cases
        $minPromo = Promo::create([
            'museum_id' => $museum->id,
            'code' => 'MIN100K',
            'title' => 'Minimal 100K',
            'discount_type' => 'fixed',
            'discount_value' => 10000,
            'min_total_price' => 100000,
            'quota' => 10,
            'used_count' => 0,
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'is_active' => true,
        ]);
        $this->actingAs($visitor)->postJson(route('user.booking.check-promo', $museum), [
            'promo_code' => 'MIN100K',
            'total_price' => 20000,
            'visit_date' => now()->addDays(2)->toDateString(),
        ])->assertStatus(422);

        $closedDate = now()->addDays(6)->toDateString();
        MuseumSpecialDate::create([
            'museum_id' => $museum->id,
            'date' => $closedDate,
            'is_closed' => true,
            'notes' => 'Tutup Khusus',
        ]);
        // Reschedule non-confirmed fails, then confirmed to closed date fails
        $this->actingAs($visitor)->post(route('bookings.reschedule', $booking), [
            'new_visit_date' => $closedDate,
        ])->assertRedirect();
        $booking->update(['status' => 'confirmed']);
        $this->actingAs($visitor)->post(route('bookings.reschedule', $booking), [
            'new_visit_date' => $closedDate,
        ])->assertRedirect();

        // Cancel already cancelled booking
        $booking->update(['status' => 'cancelled']);
        $this->actingAs($visitor)->post(route('bookings.cancel', $booking), [
            'cancellation_reason' => 'Coba batal lagi',
        ])->assertRedirect();
    }

    public function test_near_hundred_percent_http_methods_completion(): void
    {
        Storage::fake('public');
        extract($this->seedBase());

        // 1. AdminProfileController::update & Petugas\ProfileController::update with password
        $this->actingAs($admin)->put(route('admin.profile.update'), [
            'name' => 'Admin Pass Updated',
            'email' => $admin->email,
            'current_password' => 'Password123!',
            'password' => 'AdminNewPass123',
            'password_confirmation' => 'AdminNewPass123',
        ])->assertRedirect(route('admin.profile.edit'));

        $this->actingAs($petugas)->put(route('petugas.profil.update'), [
            'name' => 'Petugas Pass Updated',
            'email' => $petugas->email,
            'current_password' => 'Password123!',
            'password' => 'PetugasNewPass123',
            'password_confirmation' => 'PetugasNewPass123',
        ])->assertRedirect(route('petugas.profil'));

        // 2. GalleryWebController::index as superAdmin
        $this->actingAs($superAdmin)->get(route('galleries.index', ['museum_id' => $museum->id]))->assertOk();

        // 3. ReviewWebController::toggleHide both hide & unhide
        $revBooking = Booking::create([
            'user_id' => $visitor->id,
            'museum_id' => $museum->id,
            'nama_penanggung_jawab' => 'Visitor Edge',
            'jumlah_anggota' => 1,
            'kota_asal' => 'Bandung',
            'no_hp' => '081234567890',
            'visit_date' => now()->toDateString(),
            'adult_qty' => 1,
            'total_price' => 20000,
            'status' => 'confirmed',
        ]);
        $revTx = Transaction::create([
            'booking_id' => $revBooking->id,
            'invoice_code' => 'ITH-EXACT-999',
            'subtotal' => 20000,
            'total_amount' => 20000,
            'payment_status' => 'paid',
            'payment_method' => 'qris',
            'qr_code' => 'QR-EXACT-999',
        ]);

        // 4. ReviewController::store (unvisited blocked, then visited -> duplicate blocked) & update (delete existing photo)
        $this->actingAs($visitor)->post(route('reviews.store', $revBooking), [
            'rating' => 5,
            'comment' => 'Belum masuk gate',
        ])->assertRedirect();

        $revTx->update(['used_at' => now()]);
        $fakePhoto = UploadedFile::fake()->image('rev.jpg');
        $this->actingAs($visitor)->post(route('reviews.store', $revBooking), [
            'rating' => 5,
            'comment' => 'Sudah masuk gate',
            'photos' => [$fakePhoto],
        ])->assertRedirect();
        // Duplicate review blocked
        $this->actingAs($visitor)->post(route('reviews.store', $revBooking), [
            'rating' => 4,
            'comment' => 'Duplikat',
        ])->assertRedirect();

        $review = Review::where('booking_id', $revBooking->id)->firstOrFail();
        $this->actingAs($visitor)->put(route('reviews.update', $review), [
            'rating' => 5,
            'comment' => 'Hapus foto lama',
            'delete_photos' => 1,
        ])->assertRedirect();

        // Toggle hide twice (hide -> unhide)
        $this->actingAs($admin)->post(route('admin.reviews.toggle-hide', $review))->assertRedirect();
        $this->actingAs($admin)->post(route('admin.reviews.toggle-hide', $review))->assertRedirect();

        // 5. SpecialDateController::index (orphanAdmin 403) & store (superAdmin missing museum_id)
        $this->actingAs($orphanAdmin)->get(route('admin.special-dates.index'))->assertStatus(403);
        $this->actingAs($superAdmin)->post(route('admin.special-dates.store'), [
            'date' => now()->addDays(4)->toDateString(),
            'is_closed' => 1,
        ])->assertSessionHasErrors('museum_id');

        // 6. Petugas ValidasiController exact match + ScanController riwayat filters + QRCodeController search
        $this->actingAs($petugas)->get(route('petugas.validasi', ['invoice_code' => 'ITH-EXACT-999']))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.riwayat', ['status' => 'valid', 'date' => now()->toDateString()]))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.qrcodes.index', ['search' => 'ITH-EXACT', 'status' => 'used']))->assertOk();

        // 7. UserProfileController::edit redirects for admin & staff
        $this->actingAs($admin)->get(route('user.profile.edit'))->assertRedirect(route('admin.profile.edit'));
        $this->actingAs($petugas)->get(route('user.profile.edit'))->assertRedirect(route('petugas.profil.edit'));

        // 8. BookingController::checkQuota with specialDate quota_override
        $overrideDate = now()->addDays(7)->toDateString();
        MuseumSpecialDate::create([
            'museum_id' => $museum->id,
            'date' => $overrideDate,
            'is_closed' => false,
            'quota_override' => 12,
        ]);
        $this->actingAs($visitor)->getJson(route('user.booking.quota', ['museum' => $museum->id, 'visit_date' => $overrideDate]))
            ->assertOk();

        // 9. HomeController::search with museum having image & free ticket
        $museum->update(['image' => 'museums/sample.jpg']);
        $this->getJson(route('museums.search', ['q' => 'Geologi']))->assertOk();

        // 10. MuseumWebController::destroy with existing image file
        $museumWithImg = Museum::create([
            'name' => 'Museum Hapus Img',
            'address' => 'Bandung',
            'description' => 'Desc',
            'category' => 'museum',
            'opening_time' => '08:00:00',
            'closing_time' => '16:00:00',
            'status' => 'active',
            'image' => UploadedFile::fake()->image('del.jpg')->store('museums', 'public'),
        ]);
        $this->actingAs($superAdmin)->delete(route('museums.destroy', $museumWithImg))->assertRedirect(route('museums.index'));

        // 11. ScanController::riwayat incident_only + QRCodeController::index status=unpaid
        $this->actingAs($petugas)->get(route('petugas.riwayat', ['incident_only' => 1]))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.qrcodes.index', ['status' => 'unpaid']))->assertOk();

        // 12. AuthController::storeIntendedUrlIfNeeded with valid referer + GoogleAuthController relative redirect
        $this->withHeaders(['Referer' => url('/museum/'.$museum->id)])->get(route('login'))->assertOk();
        config(['services.google.redirect' => '/auth/google/callback']);
        $this->get(route('auth.google'))->assertRedirect();

        // 13. HomeController::search with storage/ prefix image + HomeController::index with 0 museums
        $museum->update(['image' => 'storage/museums/sample.jpg']);
        $this->getJson(route('museums.search', ['q' => 'Geologi']))->assertOk();
        Museum::query()->delete();
        $this->get(route('user.home'))->assertOk();

        // 14. UserProfileController::destroy wrong confirmation for Google user
        $googleUser = User::create([
            'name' => 'Google Edge',
            'email' => 'google.edge@test.com',
            'password' => bcrypt('Password123!'),
            'role' => 'visitor',
            'google_id' => 'gid-99999',
        ]);
        $this->actingAs($googleUser)->delete(route('user.profile.destroy'), [
            'delete_confirmation' => 'SALAH',
        ])->assertRedirect();
    }

    public function test_final_batch_http_methods_over_85_percent(): void
    {
        Notification::fake();
        extract($this->seedBase());

        // 1. MuseumWebController::index with status filter
        $this->actingAs($superAdmin)->get(route('museums.index', ['status' => 'active']))->assertOk();

        // 2. PetugasController::index as superAdmin with museum_id filter
        $this->actingAs($superAdmin)->get(route('admin.petugas.index', ['museum_id' => $museum->id]))->assertOk();

        // 3. AuthController::storeIntendedUrlIfNeeded with external referer
        $this->withHeaders(['Referer' => 'https://external.example.com/page'])->get(route('login'))->assertOk();

        // 4. GoogleAuthController::resolveRedirectUri with absolute URL
        config(['services.google.redirect' => 'https://example.com/auth/google/callback']);
        $this->get(route('auth.google'))->assertRedirect();

        // 5. HomeController::index (unknown city address) & search (image = null) + MuseumController::show (unknown city + invalid/rating_tertinggi sort)
        $cimahiMuseum = Museum::create([
            'name' => 'Museum Cimahi Unik',
            'address' => 'Jl. Rahasia No. 1, Cimahi',
            'description' => 'Museum lokal Cimahi',
            'category' => 'budaya',
            'opening_time' => '08:00:00',
            'closing_time' => '16:00:00',
            'status' => 'active',
            'image' => null,
        ]);
        $this->get(route('user.home'))->assertOk();
        $this->getJson(route('museums.search', ['q' => 'Cimahi']))->assertOk();
        $this->get(route('museum.detail', ['museum' => $cimahiMuseum->id, 'review_sort' => 'invalid_sort']))->assertOk();
        $this->get(route('museum.detail', ['museum' => $cimahiMuseum->id, 'review_sort' => 'rating_tertinggi']))->assertOk();

        // 6. UserProfileController::update (change email) & destroy (non-visitor blocked)
        $this->actingAs($visitor)->put(route('user.profile.update'), [
            'name' => 'Visitor Changed Email',
            'email' => 'visitor.changed@test.com',
        ])->assertRedirect(route('user.profile'));
        $this->actingAs($admin)->delete(route('user.profile.destroy'))->assertRedirect(route('user.profile'));

        // 7. BookingController::checkPromo (expired & inactive/quota full)
        Promo::create([
            'museum_id' => $museum->id,
            'code' => 'EXPIRED99',
            'title' => 'Promo Kedaluwarsa',
            'discount_type' => 'fixed',
            'discount_value' => 5000,
            'min_total_price' => 0,
            'quota' => 5,
            'used_count' => 0,
            'start_date' => now()->subDays(10)->toDateString(),
            'end_date' => now()->subDay()->toDateString(),
            'is_active' => true,
        ]);
        Promo::create([
            'museum_id' => $museum->id,
            'code' => 'FULL99',
            'title' => 'Promo Kuota Habis',
            'discount_type' => 'fixed',
            'discount_value' => 5000,
            'min_total_price' => 0,
            'quota' => 1,
            'used_count' => 1,
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'is_active' => true,
        ]);
        $this->actingAs($visitor)->postJson(route('user.booking.check-promo', $museum), [
            'promo_code' => 'EXPIRED99',
            'total_price' => 50000,
        ])->assertStatus(422);
        $this->actingAs($visitor)->postJson(route('user.booking.check-promo', $museum), [
            'promo_code' => 'FULL99',
            'total_price' => 50000,
        ])->assertStatus(422);

        // 8. OfflineBookingController: rombongan with single ticket & empty tickets museum
        $soloTicket = Ticket::create(['museum_id' => $otherMuseum->id, 'ticket_name' => 'Tiket Reguler', 'price' => 15000, 'slot' => 50]);
        $otherPetugas = User::create([
            'name' => 'Other Petugas',
            'email' => 'other.petugas@test.com',
            'password' => bcrypt('Password123!'),
            'role' => 'staff',
            'museum_id' => $otherMuseum->id,
        ]);
        $this->actingAs($otherPetugas)->get(route('petugas.offline-booking.create'))->assertOk();
        $this->actingAs($otherPetugas)->post(route('petugas.offline-booking.store'), [
            'visitor_type' => 'individu',
            'nama_penanggung_jawab' => 'Solo Guest',
            'payment_method' => 'cash',
            'tickets' => [$soloTicket->id => 1],
        ])->assertRedirect();

        $emptyPetugas = User::create([
            'name' => 'Empty Ticket Petugas',
            'email' => 'empty.petugas@test.com',
            'password' => bcrypt('Password123!'),
            'role' => 'staff',
            'museum_id' => $cimahiMuseum->id,
        ]);
        $this->actingAs($emptyPetugas)->get(route('petugas.offline-booking.create'))->assertOk();

        // 9. GalleryWebController::create when no museums exist
        Museum::query()->delete();
        $this->actingAs($superAdmin)->get(route('galleries.create'))->assertRedirect(route('galleries.index'));
    }

    public function test_http_classes_to_100_percent_coverage(): void
    {
        Notification::fake();
        extract($this->seedBase());

        // 1. PaymentWebController: expired pending transaction with payment & promo
        $promo = Promo::create([
            'museum_id' => $museum->id,
            'code' => 'PAYEXP10',
            'title' => 'Promo Expired Pay',
            'discount_type' => 'fixed',
            'discount_value' => 5000,
            'min_total_price' => 0,
            'quota' => 5,
            'used_count' => 1,
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'is_active' => true,
        ]);
        $expBooking = Booking::create([
            'user_id' => $visitor->id,
            'museum_id' => $museum->id,
            'promo_id' => $promo->id,
            'nama_penanggung_jawab' => 'Expired Pay Guest',
            'jumlah_anggota' => 1,
            'kota_asal' => 'Bandung',
            'no_hp' => '081234567890',
            'visit_date' => now()->addDay()->toDateString(),
            'adult_qty' => 1,
            'total_price' => 15000,
            'status' => 'pending',
        ]);
        $expTx = Transaction::create([
            'booking_id' => $expBooking->id,
            'invoice_code' => 'ITH-PAYEXP-01',
            'subtotal' => 20000,
            'total_amount' => 15000,
            'payment_status' => 'pending',
            'payment_method' => 'qris',
            'expired_at' => now()->subMinutes(5),
        ]);
        Payment::create([
            'transaction_id' => $expTx->id,
            'payment_method' => 'qris',
            'amount' => 15000,
            'payment_status' => 'pending',
        ]);
        $this->actingAs($admin)->get(route('payments.index'))->assertOk();
        $this->assertEquals('failed', $expTx->fresh()->payment_status);

        // 2. ScheduleController: preset=tomorrow, preset=all, slot, type=rombongan, type=individu
        $this->actingAs($admin)->get(route('admin.schedules.index', ['preset' => 'tomorrow', 'slot' => '08:30 - 11:00 WIB', 'type' => 'rombongan']))->assertOk();
        $this->actingAs($admin)->get(route('admin.schedules.index', ['preset' => 'all', 'type' => 'individu']))->assertOk();

        // 3. DashboardWebController: this_week, this_month, this_year, custom (empty dates)
        foreach (['this_week', 'this_month', 'this_year', 'custom'] as $period) {
            $this->actingAs($superAdmin)->get(route('admin.dashboard', ['period' => $period]))->assertOk();
        }

        // 4. UserProfileController: admin/staff redirect + past/pending paid bookings + jumlah_anggota=0 + all status filters
        $this->actingAs($admin)->get(route('user.profile'))->assertRedirect(route('admin.dashboard'));
        $this->actingAs($petugas)->get(route('user.profile'))->assertRedirect(route('petugas.dashboard'));

        $pastBooking = Booking::create([
            'user_id' => $visitor->id,
            'museum_id' => $museum->id,
            'nama_penanggung_jawab' => 'Past Guest',
            'jumlah_anggota' => 0,
            'kota_asal' => 'Bandung',
            'no_hp' => '081234567890',
            'visit_date' => now()->subDays(2)->toDateString(),
            'adult_qty' => 2,
            'total_price' => 40000,
            'status' => 'confirmed',
        ]);
        Transaction::create([
            'booking_id' => $pastBooking->id,
            'invoice_code' => 'ITH-PAST-01',
            'subtotal' => 40000,
            'total_amount' => 40000,
            'payment_status' => 'paid',
            'payment_method' => 'qris',
        ]);
        $pendingPaidBooking = Booking::create([
            'user_id' => $visitor->id,
            'museum_id' => $museum->id,
            'nama_penanggung_jawab' => 'Pending Paid Guest',
            'jumlah_anggota' => 1,
            'kota_asal' => 'Bandung',
            'no_hp' => '081234567890',
            'visit_date' => now()->addDays(2)->toDateString(),
            'adult_qty' => 1,
            'total_price' => 20000,
            'status' => 'pending',
        ]);
        Transaction::create([
            'booking_id' => $pendingPaidBooking->id,
            'invoice_code' => 'ITH-PENDPAID-01',
            'subtotal' => 20000,
            'total_amount' => 20000,
            'payment_status' => 'paid',
            'payment_method' => 'qris',
        ]);
        foreach (['aktif', 'dipakai', 'expired', 'cancelled'] as $st) {
            $this->actingAs($visitor)->get(route('user.profile', ['status' => $st]))->assertOk();
        }

        // 5. UserWebController: store admin without museum_id, update own role blocked, update admin without museum_id, update to visitor
        $this->actingAs($superAdmin)->post(route('users.store'), [
            'name' => 'No Museum Admin',
            'email' => 'nomuseum.admin@test.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'role' => 'admin',
            'museum_id' => null,
        ])->assertSessionHasErrors('museum_id');

        $this->actingAs($superAdmin)->put(route('users.update', $superAdmin), [
            'name' => $superAdmin->name,
            'email' => $superAdmin->email,
            'role' => 'visitor',
        ])->assertRedirect(route('users.index'));

        $this->actingAs($superAdmin)->put(route('users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'admin',
            'museum_id' => null,
        ])->assertSessionHasErrors('museum_id');

        $this->actingAs($superAdmin)->put(route('users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'visitor',
        ])->assertRedirect(route('users.index'));

        // 6. StoreOfflineBookingRequest: rombongan 0 tickets & no-ticket museum rombongan + OfflineBookingController individu Pelajar & Anak
        $studentTicket = Ticket::create(['museum_id' => $museum->id, 'ticket_name' => 'Tiket Pelajar', 'price' => 10000, 'slot' => 50]);
        $childTicket = Ticket::create(['museum_id' => $museum->id, 'ticket_name' => 'Tiket Anak-anak', 'price' => 5000, 'slot' => 50]);

        $this->actingAs($petugas)->post(route('petugas.offline-booking.store'), [
            'booking_type' => 'individu',
            'nama_lengkap' => 'Pelajar Offline',
            'ticket_id' => $studentTicket->id,
            'quantity' => 1,
            'payment_method' => 'cash',
        ])->assertRedirect();

        $this->actingAs($petugas)->post(route('petugas.offline-booking.store'), [
            'booking_type' => 'individu',
            'nama_lengkap' => 'Anak Offline',
            'ticket_id' => $childTicket->id,
            'quantity' => 1,
            'payment_method' => 'cash',
        ])->assertRedirect();

        $this->actingAs($petugas)->post(route('petugas.offline-booking.store'), [
            'booking_type' => 'rombongan',
            'nama_lengkap' => 'Rombongan Kosong',
            'nama_rombongan' => 'SDN 1',
            'jumlah_anggota' => 6,
            'adult_qty' => 0,
            'child_qty' => 0,
            'payment_method' => 'cash',
        ])->assertSessionHasErrors('adult_qty');

        $noTicketMuseum = Museum::create([
            'name' => 'Museum Tanpa Tiket',
            'address' => 'Bandung',
            'description' => 'Kosong',
            'category' => 'museum',
            'opening_time' => '08:00:00',
            'closing_time' => '16:00:00',
            'status' => 'active',
        ]);
        $noTicketPetugas = User::create([
            'name' => 'Petugas Tanpa Tiket',
            'email' => 'noticket.petugas@test.com',
            'password' => bcrypt('Password123!'),
            'role' => 'staff',
            'museum_id' => $noTicketMuseum->id,
        ]);
        $this->actingAs($noTicketPetugas)->post(route('petugas.offline-booking.store'), [
            'booking_type' => 'rombongan',
            'nama_penanggung_jawab' => 'Rombongan Tanpa Tiket',
            'jumlah_anggota' => 6,
            'adult_qty' => 3,
            'child_qty' => 3,
            'payment_method' => 'cash',
        ])->assertSessionHasErrors(['adult_ticket_id', 'child_ticket_id']);
    }

    public function test_google_oauth_and_offline_booking_100_percent(): void
    {
        extract($this->seedBase());

        // 1. GoogleAuthController::callback invalid state
        $this->get(route('auth.google.callback', ['error' => 'access_denied']))->assertRedirect(route('login'));

        $admin->forceFill(['google_id' => null, 'email_verified_at' => null])->save();

        Http::fake([
            'oauth2.googleapis.com/*' => Http::sequence()
                ->push(['error' => 'invalid_grant'], 400)
                ->push(['access_token' => 'tok-1'], 200)
                ->push(['access_token' => 'tok-admin'], 200)
                ->push(['access_token' => 'tok-staff'], 200),
            'www.googleapis.com/*' => Http::sequence()
                ->push([], 401)
                ->push([
                    'sub' => 'g-admin-1',
                    'email' => $admin->email,
                    'name' => $admin->name,
                    'email_verified' => true,
                ], 200)
                ->push([
                    'sub' => 'g-staff-1',
                    'email' => $petugas->email,
                    'name' => $petugas->name,
                    'email_verified' => true,
                ], 200),
        ]);

        // 2. Failed token response
        $this->withSession(['google_oauth_state' => 'state-1'])
            ->get(route('auth.google.callback', ['state' => 'state-1', 'code' => 'bad-code']))
            ->assertRedirect(route('login'));

        // 3. Failed userinfo response
        $this->withSession(['google_oauth_state' => 'state-2'])
            ->get(route('auth.google.callback', ['state' => 'state-2', 'code' => 'code-2']))
            ->assertRedirect(route('login'));

        // 4. Existing unverified admin without google_id -> admin.dashboard
        $this->withSession(['google_oauth_state' => 'state-3'])
            ->get(route('auth.google.callback', ['state' => 'state-3', 'code' => 'code-3']))
            ->assertRedirect(route('admin.dashboard'));
        $this->post(route('logout'));

        // 5. Existing staff -> petugas.dashboard
        $this->withSession(['google_oauth_state' => 'state-4'])
            ->get(route('auth.google.callback', ['state' => 'state-4', 'code' => 'code-4']))
            ->assertRedirect(route('petugas.dashboard'));
        $this->post(route('logout'));

        // 6. OfflineBookingController: petugas without museum on store + rombongan with Pelajar fallback
        $orphanPetugas = User::create([
            'name' => 'Orphan Petugas',
            'email' => 'orphan.petugas@test.com',
            'password' => bcrypt('Password123!'),
            'role' => 'staff',
            'museum_id' => null,
        ]);
        $this->actingAs($orphanPetugas)->post(route('petugas.offline-booking.store'), [
            'booking_type' => 'individu',
            'nama_penanggung_jawab' => 'Guest',
            'ticket_id' => $ticket->id,
            'quantity' => 1,
            'payment_method' => 'cash',
        ])->assertStatus(403);

        $pelajarOnlyMuseum = Museum::create([
            'name' => 'Museum Pelajar Only',
            'address' => 'Bandung',
            'description' => 'Desc',
            'category' => 'museum',
            'opening_time' => '08:00:00',
            'closing_time' => '16:00:00',
            'status' => 'active',
        ]);
        Ticket::create(['museum_id' => $pelajarOnlyMuseum->id, 'ticket_name' => 'Tiket Dewasa', 'price' => 15000, 'slot' => 50]);
        Ticket::create(['museum_id' => $pelajarOnlyMuseum->id, 'ticket_name' => 'Tiket Pelajar', 'price' => 8000, 'slot' => 50]);
        $pelajarPetugas = User::create([
            'name' => 'Pelajar Petugas',
            'email' => 'pelajar.petugas@test.com',
            'password' => bcrypt('Password123!'),
            'role' => 'staff',
            'museum_id' => $pelajarOnlyMuseum->id,
        ]);
        $this->actingAs($pelajarPetugas)->post(route('petugas.offline-booking.store'), [
            'booking_type' => 'rombongan',
            'nama_lengkap' => 'Ketua Rombongan',
            'nama_rombongan' => 'Rombongan Sekolah',
            'jumlah_anggota' => 6,
            'adult_qty' => 2,
            'child_qty' => 4,
            'payment_method' => 'cash',
        ])->assertRedirect();
    }
}
