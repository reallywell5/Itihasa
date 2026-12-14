<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Broadcast;
use App\Models\Museum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class MuseumController extends Controller
{
    public function show(Request $request, $id)
    {
        $hasIsHidden = Schema::hasColumn('reviews', 'is_hidden');
        $hasBroadcastMuseumId = Schema::hasColumn('broadcasts', 'museum_id');

        $museum = Museum::with([
            'wishlists',
            'galleries',
            'tickets',
            'reviews' => fn ($q) => $q->when($hasIsHidden, fn ($sq) => $sq->where('is_hidden', false))->with('user'),
        ])->findOrFail($id);

        // Extract city from address
        $city = '';
        if (preg_match('/(Jakarta|Bandung|Yogyakarta|Jogja|Solo|Surakarta|Surabaya|Semarang|Denpasar|Bali|Bogor|Malang|Medan|Padang|Palembang|Makassar)/i', (string) $museum->address, $matches)) {
            $city = ucfirst(strtolower($matches[1]));
        }

        // Fetch nearby museums: prioritize real Haversine distance if coordinates exist
        if ($museum->latitude !== null && $museum->longitude !== null) {
            $candidates = Museum::with(['tickets', 'wishlists'])
                ->where('id', '!=', $museum->id)
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->get()
                ->sortBy(fn (Museum $other) => $museum->distanceTo($other) ?? PHP_FLOAT_MAX)
                ->values();

            $nearbyMuseums = $candidates->take(3);
        } else {
            $nearbyQuery = Museum::with(['tickets', 'wishlists'])
                ->where('id', '!=', $museum->id);

            if ($city) {
                $nearbyQuery->where('address', 'like', "%{$city}%");
            } else {
                $nearbyQuery->where('category', $museum->category);
            }

            $nearbyMuseums = $nearbyQuery->limit(3)->get();
        }

        // If fewer than 2 nearby found, supplement with other museums
        if ($nearbyMuseums->count() < 2) {
            $supplement = Museum::with(['tickets', 'wishlists'])
                ->where('id', '!=', $museum->id)
                ->whereNotIn('id', $nearbyMuseums->pluck('id'))
                ->limit(3 - $nearbyMuseums->count())
                ->get();

            $nearbyMuseums = $nearbyMuseums->concat($supplement);
        }

        // Attach real Haversine distance & travel time estimation when coordinates exist
        foreach ($nearbyMuseums as $nearby) {
            $distanceKm = $museum->distanceTo($nearby);

            if ($distanceKm !== null) {
                $estMinutes = max(3, (int) round(($distanceKm / 25) * 60));
                $nearby->trail_distance = number_format($distanceKm, 1, ',', '.').' km';
                $nearby->trail_time = '~'.$estMinutes.' menit';
                $nearby->trail_maps_url = 'https://www.google.com/maps/dir/?api=1&origin='.$museum->latitude.','.$museum->longitude.'&destination='.$nearby->latitude.','.$nearby->longitude;
            } else {
                $nearby->trail_distance = null;
                $nearby->trail_time = null;
                $nearby->trail_maps_url = 'https://www.google.com/maps/dir/?api=1&origin='.urlencode($museum->name.' '.$museum->address).'&destination='.urlencode($nearby->name.' '.$nearby->address);
            }
        }

        // Hitung ringkasan rating dari seluruh ulasan aktif museum
        $visibleReviewsQuery = $museum->reviews()
            ->when($hasIsHidden, fn ($q) => $q->where('is_hidden', false));

        $totalReviews = (clone $visibleReviewsQuery)->count();
        $avgRating = $totalReviews > 0 ? round((float) (clone $visibleReviewsQuery)->avg('rating'), 1) : 0;

        $rawCounts = (clone $visibleReviewsQuery)
            ->selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating')
            ->all();

        $ratingCounts = [
            5 => (int) ($rawCounts[5] ?? 0),
            4 => (int) ($rawCounts[4] ?? 0),
            3 => (int) ($rawCounts[3] ?? 0),
            2 => (int) ($rawCounts[2] ?? 0),
            1 => (int) ($rawCounts[1] ?? 0),
        ];

        // Filter & sortir ulasan + paginasi
        $ratingFilter = $request->query('rating');
        $ratingFilter = in_array((string) $ratingFilter, ['1', '2', '3', '4', '5'], true) ? (int) $ratingFilter : null;

        $reviewSort = (string) $request->query('review_sort', 'terbaru');
        if (! in_array($reviewSort, ['terbaru', 'rating_tertinggi', 'rating_terendah'], true)) {
            $reviewSort = 'terbaru';
        }

        $reviewsQuery = $museum->reviews()
            ->when($hasIsHidden, fn ($q) => $q->where('is_hidden', false))
            ->when($ratingFilter !== null, fn ($q) => $q->where('rating', $ratingFilter))
            ->with('user');

        if ($reviewSort === 'rating_tertinggi') {
            $reviewsQuery->orderByDesc('rating')->latest();
        } elseif ($reviewSort === 'rating_terendah') {
            $reviewsQuery->orderBy('rating')->latest();
        } else {
            $reviewsQuery->latest();
        }

        $allReviews = $reviewsQuery
            ->paginate(5, ['*'], 'reviews_page')
            ->withQueryString();

        // Ambil pengumuman darurat / informasi resmi aktif (Lokal Museum & Global)
        $activeBroadcasts = Broadcast::active()
            ->forRole('visitor')
            ->when($hasBroadcastMuseumId, function ($query) use ($museum) {
                $query->where(function ($q) use ($museum) {
                    $q->where('museum_id', $museum->id)
                        ->orWhereNull('museum_id');
                });
            })
            ->latest()
            ->get();

        return view('user.museum-detail', compact(
            'museum',
            'nearbyMuseums',
            'allReviews',
            'totalReviews',
            'avgRating',
            'ratingCounts',
            'ratingFilter',
            'reviewSort',
            'activeBroadcasts'
        ));
    }
}
