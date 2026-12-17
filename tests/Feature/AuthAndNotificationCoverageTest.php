<?php

namespace Tests\Feature;

use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AuthAndNotificationCoverageTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_login_register_and_logout_flows(): void
    {
        Notification::fake();

        $this->get(route('login'))->assertStatus(200);
        $this->get(route('register'))->assertStatus(200);

        // Register visitor -> redirects back to login (no auto-login)
        $registerResponse = $this->post(route('register.process'), [
            'name' => 'Pengunjung Baru',
            'email' => 'baru@test.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);
        $registerResponse->assertRedirect(route('login'));
        $this->assertGuest();

        // Invalid login
        $this->post(route('login.process'), [
            'email' => 'baru@test.com',
            'password' => 'SalahPass123',
        ])->assertSessionHasErrors('email');

        // Login as visitor even if url.intended was /admin/reviews -> must go to user.home (never 403)
        $this->withSession(['url.intended' => url('/admin/reviews')])
            ->post(route('login.process'), [
                'email' => 'baru@test.com',
                'password' => 'Password123',
            ])->assertRedirect(route('user.home'));
        $this->assertAuthenticated();
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        // Login as admin & staff
        $admin = User::create([
            'name' => 'Admin Auth',
            'email' => 'admin.auth@test.com',
            'password' => bcrypt('Password123'),
            'role' => 'admin',
        ]);
        $this->post(route('login.process'), [
            'email' => $admin->email,
            'password' => 'Password123',
        ])->assertRedirect(route('admin.dashboard'));
        $this->post(route('logout'));

        $staff = User::create([
            'name' => 'Staff Auth',
            'email' => 'staff.auth@test.com',
            'password' => bcrypt('Password123'),
            'role' => 'staff',
        ]);
        $this->post(route('login.process'), [
            'email' => $staff->email,
            'password' => 'Password123',
        ])->assertRedirect(route('petugas.dashboard'));
    }

    public function test_password_reset_and_email_verification_flows(): void
    {
        Notification::fake();

        $user = User::create([
            'name' => 'Reset User',
            'email' => 'reset@test.com',
            'password' => bcrypt('OldPassword123'),
            'role' => 'visitor',
            'email_verified_at' => null,
        ]);

        // Forgot password form & submit (unknown & valid email)
        $this->get(route('password.request'))->assertStatus(200);
        $this->post(route('password.email'), ['email' => 'tidakada@test.com'])->assertSessionHasErrors('email');
        $this->post(route('password.email'), ['email' => $user->email])->assertSessionHasNoErrors();

        // Reset password form & submit (invalid token & valid token)
        $token = Password::createToken($user);
        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))->assertStatus(200);
        $this->post(route('password.update'), [
            'token' => 'invalid-token',
            'email' => $user->email,
            'password' => 'NewPassword123',
            'password_confirmation' => 'NewPassword123',
        ])->assertSessionHasErrors('email');
        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NewPassword123',
            'password_confirmation' => 'NewPassword123',
        ])->assertRedirect(route('login'));

        // Email verification notice, resend, and signed verify
        $this->actingAs($user)->get(route('verification.notice'))->assertStatus(200);
        $this->actingAs($user)->post(route('verification.send'))->assertSessionHas('success');

        $verifyUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(30),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );
        $this->actingAs($user)->get($verifyUrl)->assertRedirect();
        $this->assertNotNull($user->fresh()->email_verified_at);

        // Already verified user redirects to profile on notice & resend
        $this->actingAs($user->fresh())->get(route('verification.notice'))->assertRedirect(route('user.profile'));
        $this->actingAs($user->fresh())->post(route('verification.send'))->assertRedirect(route('user.profile'));
    }

    public function test_notification_controller_endpoints(): void
    {
        $user = User::create([
            'name' => 'Notif User',
            'email' => 'notif.ctrl@test.com',
            'password' => bcrypt('Password123'),
            'role' => 'visitor',
        ]);

        $note = SystemNotification::create([
            'user_id' => $user->id,
            'category' => 'pesanan_baru',
            'title' => 'Pesanan Baru',
            'message' => 'Detail pesanan',
            'urgency' => 'info',
            'is_read' => false,
        ]);

        $this->actingAs($user)->get(route('notifications.index'))->assertStatus(200);
        $this->actingAs($user)->get(route('notifications.index', ['tab' => 'transaksi']))->assertStatus(200);
        $this->actingAs($user)->get(route('notifications.index', ['tab' => 'broadcast']))->assertStatus(200);

        $this->actingAs($user)->getJson(route('notifications.recent'))
            ->assertOk()
            ->assertJsonStructure(['unread_count', 'items']);

        $this->actingAs($user)->postJson(route('notifications.read', 'tx_'.$note->id))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->actingAs($user)->post(route('notifications.read', 'tx_'.$note->id))
            ->assertRedirect();

        $this->actingAs($user)->postJson(route('notifications.mark-all-read'))
            ->assertOk()
            ->assertJson(['success' => true, 'unread_count' => 0]);

        $this->actingAs($user)->post(route('notifications.mark-all-read'))
            ->assertRedirect();
    }
}
