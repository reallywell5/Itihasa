<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Museum;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $allMuseums = Museum::with(['wishlists', 'tickets'])->get();
        $totalMuseumCount = $allMuseums->count();
        $minCatalogPrice = $allMuseums
            ->map(fn ($m) => $m->tickets->min('price'))
            ->filter(fn ($p) => $p !== null)
            ->min();

        // Ekstraksi daftar kota dari database
        $cities = $allMuseums->map(function ($m) {
            $addr = $m->address ?? '';
            if (preg_match('/(Jakarta|Bandung|Yogyakarta|Jogja|Solo|Surakarta|Surabaya|Semarang|Denpasar|Bali|Bogor|Malang|Medan|Padang|Palembang|Makassar)/i', $addr, $match)) {
                return ucfirst(strtolower($match[1]));
            }

            return trim(explode(',', $addr)[0] ?? '');
        })->filter()->unique()->values()->all();

        if (empty($cities)) {
            $cities = ['Bandung', 'Jakarta', 'Yogyakarta', 'Solo'];
        }

        $sort = (string) $request->query('sort', 'nama');
        if (! in_array($sort, ['nama', 'rating', 'harga_terendah', 'terpopuler'], true)) {
            $sort = 'nama';
        }

        $query = Museum::with(['wishlists', 'tickets', 'galleries'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->withMin('tickets', 'price')
            ->when($request->filled('search'), function ($query) use ($request) {
                $this->applyKeywordFilter($query, $request->search);
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category', $request->category);
            })
            ->when($request->filled('city'), function ($query) use ($request) {
                $city = $request->city;
                $query->where('address', 'like', "%{$city}%");
            });

        // Filter Rentang Harga di level query agar kompatibel dengan paginasi
        if ($request->filled('price_range')) {
            $range = $request->price_range;
            if ($range === 'free') {
                $query->where(function ($q) {
                    $q->whereDoesntHave('tickets')
                        ->orWhereHas('tickets', fn ($t) => $t->where('price', 0));
                });
            } elseif ($range === 'under_25k') {
                $query->whereHas('tickets', fn ($t) => $t->where('price', '>', 0)->where('price', '<=', 25000));
            } elseif ($range === '25k_50k') {
                $query->whereHas('tickets', fn ($t) => $t->where('price', '>', 25000)->where('price', '<=', 50000));
            } elseif ($range === 'above_50k') {
                $query->whereHas('tickets', fn ($t) => $t->where('price', '>', 50000));
            }
        }

        // Pengurutan katalog museum
        if ($sort === 'rating') {
            $query->orderByRaw('COALESCE(reviews_avg_rating, 0) DESC')->orderBy('name');
        } elseif ($sort === 'harga_terendah') {
            $query->orderByRaw('COALESCE(tickets_min_price, 0) ASC')->orderBy('name');
        } elseif ($sort === 'terpopuler') {
            $query->orderByDesc('reviews_count')->orderByRaw('COALESCE(reviews_avg_rating, 0) DESC')->orderBy('name');
        } else {
            $query->orderBy('name');
        }

        $museums = $query->get();

        $categories = [
            'museum' => 'Museum Sejarah',
            'seni' => 'Seni & Galeri',
            'budaya' => 'Budaya & Etnik',
            'alam' => 'Alam & Sains',
            'religius' => 'Religius',
        ];

        return view('user.home', compact('museums', 'cities', 'categories', 'sort', 'totalMuseumCount', 'minCatalogPrice'));
    }

    public function search(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));
        if ($keyword === '') {
            return response()->json([]);
        }

        $categories = [
            'museum' => 'Museum Sejarah',
            'seni' => 'Seni & Galeri',
            'budaya' => 'Budaya & Etnik',
            'alam' => 'Alam & Sains',
            'religius' => 'Religius',
        ];

        $museums = Museum::with('tickets')
            ->tap(fn ($q) => $this->applyKeywordFilter($q, $keyword))
            ->orderBy('name')
            ->limit(8)
            ->get()
            ->map(function (Museum $museum) use ($categories) {
                $lowest = $museum->tickets->min('price');
                $priceText = ($lowest !== null && $lowest > 0)
                    ? 'Mulai Rp '.number_format($lowest, 0, ',', '.')
                    : 'Gratis';

                $imageUrl = $museum->image
                    ? (str_starts_with($museum->image, 'storage/') ? asset($museum->image) : asset('storage/'.$museum->image))
                    : asset('images/institutional/hero-museum.jpg');

                return [
                    'id' => $museum->id,
                    'name' => $museum->name,
                    'category' => $categories[$museum->category] ?? ucfirst($museum->category ?? 'Museum'),
                    'address' => trim(explode(',', $museum->address)[0] ?? $museum->address),
                    'price' => $priceText,
                    'image' => $imageUrl,
                    'detail_url' => route('museum.detail', $museum->id),
                    'booking_url' => route('user.booking', $museum->id),
                ];
            })
            ->values();

        return response()->json($museums);
    }

    private function applyKeywordFilter($query, string $rawKeyword): void
    {
        $search = trim($rawKeyword);
        $lower = mb_strtolower($search);

        $synonymMap = [
            'art' => 'seni',
            'lukisan' => 'seni',
            'patung' => 'seni',
            'sains' => 'alam',
            'ilmu' => 'alam',
            'fosil' => 'alam',
            'dinosaurus' => 'alam',
            'kebudayaan' => 'budaya',
            'etnik' => 'budaya',
            'tionghoa' => 'budaya',
            'sejarah' => 'museum',
        ];

        $mappedCategory = $synonymMap[$lower] ?? null;

        $query->where(function ($q) use ($search, $mappedCategory) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('address', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('category', 'like', "%{$search}%")
                ->orWhere('facilities', 'like', "%{$search}%");

            if ($mappedCategory !== null) {
                $q->orWhere('category', $mappedCategory);
            }
        });
    }
}
