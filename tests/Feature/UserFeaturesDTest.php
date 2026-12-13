<?php

namespace Tests\Feature;

use App\Models\Museum;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserFeaturesDTest extends TestCase
{
    use RefreshDatabase;

    public function test_museum_detail_displays_nearby_museums_in_same_city(): void
    {
        $museum1 = Museum::create([
            'name' => 'Museum Gedung Sate',
            'address' => 'Jl. Diponegoro, Bandung',
            'latitude' => -6.9024812,
            'longitude' => 107.6188100,
            'category' => 'museum',
            'description' => 'Gedung bersejarah',
            'opening_time' => '08:00:00',
            'closing_time' => '16:00:00',
        ]);

        $museum2 = Museum::create([
            'name' => 'Museum Pos Indonesia',
            'address' => 'Jl. Cilaki, Bandung',
            'latitude' => -6.9019800,
            'longitude' => 107.6197700,
            'category' => 'museum',
            'description' => 'Museum pos dan perangko',
            'opening_time' => '08:00:00',
            'closing_time' => '16:00:00',
        ]);

        $museum3 = Museum::create([
            'name' => 'Museum Nasional',
            'address' => 'Jakarta Pusat',
            'latitude' => -6.1764021,
            'longitude' => 106.8215901,
            'category' => 'museum',
            'description' => 'Museum nasional',
            'opening_time' => '08:00:00',
            'closing_time' => '16:00:00',
        ]);

        $expectedDistance = number_format($museum1->distanceTo($museum2), 1, ',', '.').' km';

        $response = $this->get(route('museum.detail', $museum1->id));
        $response->assertOk();
        $response->assertSee('RUTE WISATA 1 HARI');
        $response->assertSee('Museum Terdekat');
        $response->assertSee('Museum Pos Indonesia');
        $response->assertSee($expectedDistance);
    }
}
