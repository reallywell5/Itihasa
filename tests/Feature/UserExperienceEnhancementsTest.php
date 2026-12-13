<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Museum;
use App\Models\Review;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class UserExperienceEnhancementsTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $email = 'visitor@example.com', string $role = 'visitor', ?string $googleId = null): User
    {
        return User::create([
            'name' => 'Pengunjung Uji',
            'email' => $email,
            'google_id' => $googleId,
            'password' => Hash::make('Password123'),
            'role' => $role,
        ]);
    }

    private function createMuseum(string $name, array $overrides = []): Museum
    {
        return Museum::create(array_merge([
            'name' => $name,
            'category' => 'museum',
            'status' => 'active',
            'address' => 'Jl. Asia Afrika No. 65, Bandung',
            'description' => 'Deskripsi museum uji.',
            'opening_time' => '08:00:00',
            'closing_time' => '16:00:00',
        ], $overrides));
    }

    public function test_wishlist_validates_museum_existence_and_uses_indonesian_messages(): void
    {
        $user = $this->createUser();
        $museum = $this->createMuseum('Museum KAA');

        $this->actingAs($user)
            ->post(route('user.wishlist.store', 999999))
            ->assertNotFound();

        $this->actingAs($user)
            ->post(route('user.wishlist.store', $museum->id))
            ->assertRedirect()
            ->assertSessionHas('success', 'Museum ditambahkan ke wishlist.');

        $this->assertDatabaseHas('wishlists', [
            'user_id' => $user->id,
            'museum_id' => $museum->id,
        ]);

        $this->actingAs($user)
            ->post(route('user.wishlist.store', $museum->id))
            ->assertRedirect()
            ->assertSessionHas('success', 'Museum dihapus dari wishlist.');

        $this->assertDatabaseMissing('wishlists', [
            'user_id' => $user->id,
            'museum_id' => $museum->id,
        ]);
    }

    public function test_wishlist_index_is_paginated(): void
    {
        $user = $this->createUser();

        for ($i = 1; $i <= 11; $i++) {
            $museum = $this->createMuseum("Museum Wishlist {$i}");
            Wishlist::create([
                'user_id' => $user->id,
                'museum_id' => $museum->id,
            ]);
        }

        $response = $this->actingAs($user)->get(route('user.wishlist'));
        $response->assertOk();
        $response->assertViewHas('wishlists', fn ($w) => $w->total() === 11 && $w->count() === 9);
    }

    public function test_museum_detail_filters_sorts_and_paginates_reviews(): void
    {
        $museum = $this->createMuseum('Museum Geologi');

        for ($i = 1; $i <= 6; $i++) {
            $reviewer = $this->createUser("reviewer{$i}@example.com");
            $booking = Booking::create([
                'user_id' => $reviewer->id,
                'museum_id' => $museum->id,
                'visit_date' => now()->toDateString(),
                'status' => 'active',
                'jumlah_anggota' => 1,
                'nama_penanggung_jawab' => $reviewer->name,
                'no_hp' => '081234567890',
                'kota_asal' => 'Bandung',
                'total_price' => 25000,
            ]);

            Review::create([
                'user_id' => $reviewer->id,
                'museum_id' => $museum->id,
                'booking_id' => $booking->id,
                'rating' => $i <= 2 ? 3 : 5,
                'comment' => "Ulasan ke-{$i}",
                'is_hidden' => false,
            ]);
        }

        // Default page 1 shows 5 out of 6
        $this->get(route('museum.detail', $museum->id))
            ->assertOk()
            ->assertViewHas('totalReviews', 6)
            ->assertViewHas('allReviews', fn ($r) => $r->total() === 6 && $r->count() === 5);

        // Filter rating 3 shows 2 reviews while totalReviews remains 6
        $this->get(route('museum.detail', ['museum' => $museum->id, 'rating' => 3]))
            ->assertOk()
            ->assertViewHas('totalReviews', 6)
            ->assertViewHas('allReviews', fn ($r) => $r->total() === 2 && $r->every(fn ($rev) => $rev->rating === 3));

        // Sort rating_terendah puts 3-star reviews first
        $this->get(route('museum.detail', ['museum' => $museum->id, 'review_sort' => 'rating_terendah']))
            ->assertOk()
            ->assertViewHas('allReviews', fn ($r) => $r->first()->rating === 3);
    }

    public function test_nearby_museums_use_real_haversine_distance_when_coordinates_exist(): void
    {
        $origin = $this->createMuseum('Museum Utama', [
            'latitude' => -6.9211,
            'longitude' => 107.6096,
        ]);

        $far = $this->createMuseum('Museum Jauh', [
            'latitude' => -6.1754,
            'longitude' => 106.8272,
        ]);

        $near = $this->createMuseum('Museum Dekat', [
            'latitude' => -6.9007,
            'longitude' => 107.6215,
        ]);

        $response = $this->get(route('museum.detail', $origin->id));
        $response->assertOk();
        $response->assertViewHas('nearbyMuseums', function ($nearby) use ($near, $origin) {
            $first = $nearby->first();
            $expectedKm = number_format($origin->distanceTo($near), 1, ',', '.').' km';

            return $first->id === $near->id && $first->trail_distance === $expectedKm;
        });

        // Without coordinates, trail_distance must be null (no hardcoded dummy)
        $noCoords = $this->createMuseum('Museum Tanpa Koordinat');
        $this->get(route('museum.detail', $noCoords->id))
            ->assertOk()
            ->assertViewHas('nearbyMuseums', fn ($nearby) => $nearby->every(fn ($m) => $m->trail_distance === null));
    }

    public function test_home_catalog_displays_all_museums_in_slider(): void
    {
        for ($i = 1; $i <= 11; $i++) {
            $m = $this->createMuseum(sprintf('Museum %02d', $i));
            Ticket::create([
                'museum_id' => $m->id,
                'ticket_name' => 'Reguler',
                'price' => (12 - $i) * 5000,
                'slot' => 100,
            ]);
        }

        // All museums loaded directly into the horizontal slider (no pagination bar)
        $this->get(route('user.home'))
            ->assertOk()
            ->assertViewHas('museums', fn ($m) => $m->count() === 11);
    }

    public function test_visitor_can_delete_own_account_with_valid_password(): void
    {
        $user = $this->createUser('hapus@example.com');

        // Wrong password fails
        $this->actingAs($user)
            ->delete(route('user.profile.destroy'), ['delete_password' => 'Salah123'])
            ->assertSessionHasErrors('delete_password');

        $this->assertDatabaseHas('users', ['id' => $user->id]);

        // Correct password deletes account
        $this->actingAs($user)
            ->delete(route('user.profile.destroy'), ['delete_password' => 'Password123'])
            ->assertRedirect(route('user.home'))
            ->assertSessionHas('success');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_google_user_can_delete_account_with_hapus_confirmation(): void
    {
        $user = $this->createUser('google-del@example.com', 'visitor', 'google-sub-123');

        $this->actingAs($user)
            ->delete(route('user.profile.destroy'), ['confirm_text' => 'HAPUS'])
            ->assertRedirect(route('user.home'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_google_oauth_redirect_and_callback_flow(): void
    {
        // Unconfigured shows friendly error
        config(['services.google.client_id' => null, 'services.google.client_secret' => null]);
        $this->get(route('auth.google'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        // Configured redirects to Google OAuth
        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => '/auth/google/callback',
        ]);

        $redirect = $this->get(route('auth.google'));
        $redirect->assertRedirect();
        $this->assertStringContainsString('accounts.google.com/o/oauth2/v2/auth', $redirect->headers->get('Location'));

        $state = session('google_oauth_state');
        $this->assertNotEmpty($state);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'fake-access-token'], 200),
            'https://www.googleapis.com/oauth2/v3/userinfo' => Http::response([
                'sub' => 'google-uid-999',
                'email' => 'pengunjung.google@example.com',
                'name' => 'Pengunjung Google',
                'email_verified' => true,
            ], 200),
        ]);

        $this->withSession(['google_oauth_state' => $state])
            ->get(route('auth.google.callback', ['state' => $state, 'code' => 'auth-code-123']))
            ->assertRedirect(route('user.home'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'pengunjung.google@example.com',
            'google_id' => 'google-uid-999',
            'role' => 'visitor',
        ]);
    }

    public function test_download_ticket_route_is_removed(): void
    {
        $user = $this->createUser();

        $this->actingAs($user)
            ->get('/transaction/1/download-ticket')
            ->assertNotFound();
    }
}
