<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Museum;
use App\Models\Ticket;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OperationalRolesHardeningTest extends TestCase
{
    use RefreshDatabase;

    private function createMuseum(string $name): Museum
    {
        return Museum::create([
            'name' => $name,
            'category' => 'museum',
            'status' => 'active',
            'address' => 'Jl. Asia Afrika No. 65, Bandung',
            'description' => 'Museum uji.',
            'opening_time' => '08:00:00',
            'closing_time' => '16:00:00',
        ]);
    }

    private function createUser(string $email, string $role, ?int $museumId = null): User
    {
        return User::create([
            'name' => 'User '.$role,
            'email' => $email,
            'password' => Hash::make('Password123'),
            'role' => $role,
            'museum_id' => $museumId,
        ]);
    }

    public function test_admin_can_update_museum_coordinates(): void
    {
        $museum = $this->createMuseum('Museum KAA');
        $admin = $this->createUser('admin@example.com', 'admin', $museum->id);

        $this->actingAs($admin)
            ->put(route('admin.museum.profile.update'), [
                'name' => 'Museum KAA',
                'category' => 'museum',
                'address' => 'Jl. Asia Afrika, Bandung',
                'latitude' => -6.9211,
                'longitude' => 107.6096,
                'description' => 'Deskripsi lengkap museum.',
            ])
            ->assertRedirect(route('admin.museum.profile.edit'));

        $museum->refresh();
        $this->assertEquals(-6.9211, $museum->latitude);
        $this->assertEquals(107.6096, $museum->longitude);
    }

    public function test_admin_and_petugas_password_change_requires_current_password_and_strength(): void
    {
        $museum = $this->createMuseum('Museum Geologi');
        $admin = $this->createUser('admin2@example.com', 'admin', $museum->id);
        $staff = $this->createUser('staff@example.com', 'staff', $museum->id);

        // Admin cannot change password without current_password
        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => $admin->name,
                'email' => $admin->email,
                'password' => 'Baru1234',
                'password_confirmation' => 'Baru1234',
            ])
            ->assertSessionHasErrors('current_password');

        // Admin cannot set weak password (no numbers)
        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => $admin->name,
                'email' => $admin->email,
                'current_password' => 'Password123',
                'password' => 'HanyaHurufSaja',
                'password_confirmation' => 'HanyaHurufSaja',
            ])
            ->assertSessionHasErrors('password');

        // Petugas cannot change password without current_password
        $this->actingAs($staff)
            ->put(route('petugas.profil.update'), [
                'name' => $staff->name,
                'email' => $staff->email,
                'password' => 'Baru1234',
                'password_confirmation' => 'Baru1234',
            ])
            ->assertSessionHasErrors('current_password');
    }

    public function test_petugas_manual_validation_blocks_cross_museum_ticket_lookup(): void
    {
        $museumA = $this->createMuseum('Museum A');
        $museumB = $this->createMuseum('Museum B');
        $staffA = $this->createUser('staffa@example.com', 'staff', $museumA->id);
        $visitor = $this->createUser('vis@example.com', 'visitor');

        $bookingB = Booking::create([
            'user_id' => $visitor->id,
            'museum_id' => $museumB->id,
            'visit_date' => now()->toDateString(),
            'status' => 'active',
            'jumlah_anggota' => 1,
            'nama_penanggung_jawab' => 'Rahasia Pengunjung B',
            'no_hp' => '081234567890',
            'kota_asal' => 'Bandung',
            'total_price' => 25000,
        ]);

        $trxB = Transaction::create([
            'booking_id' => $bookingB->id,
            'museum_id' => $museumB->id,
            'invoice_code' => 'ITH-CROSS-001',
            'subtotal' => 25000,
            'admin_fee' => 0,
            'total_amount' => 25000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
        ]);

        $response = $this->actingAs($staffA)
            ->get(route('petugas.validasi', ['invoice_code' => $trxB->invoice_code]));

        $response->assertOk();
        $response->assertViewHas('transaction', null);
        $response->assertSee('museum lain');
        $response->assertDontSee('vis@example.com');
    }

    public function test_petugas_manual_validation_supports_partial_prefix_and_suffix_search(): void
    {
        $museum = $this->createMuseum('Museum KAA');
        $staff = $this->createUser('staff-partial@example.com', 'staff', $museum->id);
        $visitor = $this->createUser('vis-partial@example.com', 'visitor');

        $booking = Booking::create([
            'user_id' => $visitor->id,
            'museum_id' => $museum->id,
            'visit_date' => now()->toDateString(),
            'status' => 'active',
            'jumlah_anggota' => 1,
            'nama_penanggung_jawab' => 'Budi Parsial',
            'no_hp' => '081234567890',
            'kota_asal' => 'Bandung',
            'total_price' => 25000,
        ]);

        $trx = Transaction::create([
            'booking_id' => $booking->id,
            'museum_id' => $museum->id,
            'invoice_code' => 'ITH-2026-XYZ99',
            'subtotal' => 25000,
            'admin_fee' => 0,
            'total_amount' => 25000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
        ]);

        // Cari dengan beberapa karakter awal
        $this->actingAs($staff)
            ->get(route('petugas.validasi', ['invoice_code' => 'ITH-2026']))
            ->assertOk()
            ->assertViewHas('transaction', fn ($t) => $t && $t->id === $trx->id)
            ->assertSee('ITH-2026-XYZ99');

        // Cari dengan beberapa karakter akhir
        $this->actingAs($staff)
            ->get(route('petugas.validasi', ['invoice_code' => 'XYZ99']))
            ->assertOk()
            ->assertViewHas('transaction', fn ($t) => $t && $t->id === $trx->id)
            ->assertSee('ITH-2026-XYZ99');
    }

    public function test_shift_handover_rejects_incoming_officer_from_another_museum(): void
    {
        $museumA = $this->createMuseum('Museum A');
        $museumB = $this->createMuseum('Museum B');
        $staffA = $this->createUser('staffa2@example.com', 'staff', $museumA->id);
        $staffB = $this->createUser('staffb2@example.com', 'staff', $museumB->id);

        $this->actingAs($staffA)
            ->post(route('petugas.shift-handover.store'), [
                'notes' => 'Shift berjalan lancar.',
                'cash_counted' => 100000,
                'gate_condition' => 'normal',
                'incoming_officer_id' => $staffB->id,
            ])
            ->assertSessionHasErrors('incoming_officer_id');
    }

    public function test_super_admin_audit_logs_and_user_password_policy(): void
    {
        $museum = $this->createMuseum('Museum Nusantara');
        $superAdmin = $this->createUser('sa@example.com', 'super_admin');

        // Weak password rejected on user creation
        $this->actingAs($superAdmin)
            ->post(route('users.store'), [
                'name' => 'Admin Baru',
                'email' => 'adminbaru@example.com',
                'password' => 'tanpaangka',
                'password_confirmation' => 'tanpaangka',
                'role' => 'admin',
                'museum_id' => $museum->id,
            ])
            ->assertSessionHasErrors('password');

        // Strong password succeeds & creates audit log
        $this->actingAs($superAdmin)
            ->post(route('users.store'), [
                'name' => 'Admin Baru',
                'email' => 'adminbaru@example.com',
                'password' => 'Kuat1234',
                'password_confirmation' => 'Kuat1234',
                'role' => 'admin',
                'museum_id' => $museum->id,
            ])
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $superAdmin->id,
            'action' => 'user.created',
        ]);

        // Status change creates audit log
        $this->actingAs($superAdmin)
            ->post(route('admin.museums.status', $museum->id), [
                'status' => 'renovation',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $superAdmin->id,
            'action' => 'museum.status_updated',
            'target_id' => $museum->id,
        ]);

        // Super Admin can view Audit Log page
        $this->actingAs($superAdmin)
            ->get(route('admin.audit-logs.index'))
            ->assertOk()
            ->assertSee('Audit Log Aktivitas');
    }

    public function test_petugas_can_create_offline_booking_without_column_error(): void
    {
        $museum = $this->createMuseum('Museum KAA');
        $museum->update([
            'operational_hours' => collect(Museum::dayKeys())->mapWithKeys(fn ($d) => [
                $d => ['closed' => false, 'sessions' => [['open' => '08:00', 'close' => '17:00']]],
            ])->all(),
        ]);
        $staff = $this->createUser('staff-offline@example.com', 'staff', $museum->id);
        $ticket = Ticket::create([
            'museum_id' => $museum->id,
            'ticket_name' => 'Umum (Gratis)',
            'price' => 0,
            'slot' => 100,
        ]);

        $response = $this->actingAs($staff)->post(route('petugas.offline-booking.store'), [
            'booking_type' => 'individu',
            'nama_lengkap' => 'Aurell',
            'time_slot' => '08:30 - 11:00',
            'payment_method' => 'cash',
            'ticket_id' => $ticket->id,
            'quantity' => 1,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('bookings', [
            'museum_id' => $museum->id,
            'nama_penanggung_jawab' => 'Aurell',
            'is_offline' => true,
        ]);
    }
}
