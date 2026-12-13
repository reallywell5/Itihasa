<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Broadcast;
use App\Models\Museum;
use App\Models\MuseumGallery;
use App\Models\Review;
use App\Models\Ticket;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardWebController extends Controller
{
    /**
     * Persentase fee platform Itihasa atas transaksi tiket lunas (5%).
     */
    public const PLATFORM_FEE_RATE = 0.05;

    public function index(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();
        $museumId = $user->museum_id;

        // Ambil Pengumuman / Broadcast Aktif untuk peran ini
        $activeBroadcasts = Broadcast::active()
            ->forRole($user->role)
            ->latest()
            ->get();

        // Filter Rentang Waktu
        $period = $request->input('period', 'all');
        $customStart = $request->input('start_date');
        $customEnd = $request->input('end_date');

        [$startDate, $endDate, $periodLabel] = $this->resolveDateRange($period, $customStart, $customEnd);

        if ($isSuperAdmin) {
            // ======================================================================
            // STATISTIK SUPER ADMIN: MONITORING EKOSISTEM & FINANSIAL PLATFORM ITIHASA
            // ======================================================================
            $totalMuseums = Museum::count();
            $activeMuseumsCount = Museum::where('status', 'active')->count();
            $renovationMuseumsCount = Museum::where('status', 'renovation')->count();
            $totalAdmins = User::where('role', 'admin')->count();
            $totalStaff = User::where('role', 'staff')->count();
            $totalVisitors = User::where('role', 'visitor')->count();

            $baseTxQuery = Transaction::query()
                ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                });

            // 1. Ringkasan Finansial Terpisah (Poin 5 & 6)
            $totalRevenue = (int) (clone $baseTxQuery)->where('payment_status', 'paid')->sum('total_amount');
            $totalTransactions = (clone $baseTxQuery)->count();
            $paidTransactions = (clone $baseTxQuery)->where('payment_status', 'paid')->count();
            $pendingTransactions = (clone $baseTxQuery)->where('payment_status', 'pending')->count();

            // Hak Fee Platform Itihasa (5%) vs Hak Bersih Mitra Museum (95%)
            $platformFeeTotal = (int) round($totalRevenue * self::PLATFORM_FEE_RATE);
            $museumsNetPayoutTotal = $totalRevenue - $platformFeeTotal;

            // 2. Operasional Ekosistem: Tiket Terjual (Total Pax) & Penggunaan Tiket (Gate)
            $totalTicketsSold = (int) Booking::whereHas('transactions', function ($q) use ($startDate, $endDate) {
                $q->where('payment_status', 'paid')
                    ->when($startDate && $endDate, fn ($tq) => $tq->whereBetween('created_at', [$startDate, $endDate]));
            })->sum(DB::raw('COALESCE(NULLIF(jumlah_anggota, 0), adult_qty + student_qty + child_qty, 1)'));

            $totalQrCodes = (int) Transaction::whereNotNull('used_at')
                ->when($startDate && $endDate, fn ($q) => $q->whereBetween('updated_at', [$startDate, $endDate]))
                ->sum(DB::raw('COALESCE(NULLIF(scanned_pax, 0), 1)'));

            // 3. Matriks Performa Keuangan & Operasional Per Museum (Poin 7)
            $museumPerformances = Museum::with([
                'adminUser',
                'staffUsers',
            ])->get()->map(function ($museum) use ($startDate, $endDate) {
                $txQuery = Transaction::whereHas('booking', fn ($q) => $q->where('museum_id', $museum->id))
                    ->when($startDate && $endDate, fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate]));

                $revenue = (int) (clone $txQuery)->where('payment_status', 'paid')->sum('total_amount');
                $txCount = (clone $txQuery)->count();
                $paidCount = (clone $txQuery)->where('payment_status', 'paid')->count();

                $platformFee = (int) round($revenue * self::PLATFORM_FEE_RATE);
                $netRevenue = $revenue - $platformFee;

                $ticketsSold = (int) Booking::where('museum_id', $museum->id)
                    ->whereHas('transactions', function ($q) use ($startDate, $endDate) {
                        $q->where('payment_status', 'paid')
                            ->when($startDate && $endDate, fn ($tq) => $tq->whereBetween('created_at', [$startDate, $endDate]));
                    })->sum(DB::raw('COALESCE(NULLIF(jumlah_anggota, 0), adult_qty + student_qty + child_qty, 1)'));

                $ticketsUsed = (int) Transaction::whereNotNull('used_at')
                    ->whereHas('booking', fn ($q) => $q->where('museum_id', $museum->id))
                    ->when($startDate && $endDate, fn ($q) => $q->whereBetween('updated_at', [$startDate, $endDate]))
                    ->sum(DB::raw('COALESCE(NULLIF(scanned_pax, 0), 1)'));

                $usageRate = $ticketsSold > 0 ? min(100, round(($ticketsUsed / $ticketsSold) * 100, 1)) : 0;

                return [
                    'id' => $museum->id,
                    'name' => $museum->name,
                    'status' => $museum->status ?? 'active',
                    'category' => $museum->category,
                    'address' => $museum->address,
                    'image' => $museum->image,
                    'admin_name' => $museum->adminUser?->name,
                    'admin_email' => $museum->adminUser?->email,
                    'staff_count' => $museum->staffUsers->count(),
                    'transactions_count' => $txCount,
                    'paid_transactions_count' => $paidCount,
                    'revenue' => $revenue,
                    'platform_fee' => $platformFee,
                    'net_revenue' => $netRevenue,
                    'tickets_sold' => $ticketsSold,
                    'tickets_used' => $ticketsUsed,
                    'usage_rate' => $usageRate,
                ];
            });

            $recentTransactions = Transaction::with(['booking.user', 'booking.museum'])
                ->when($startDate && $endDate, fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate]))
                ->latest()
                ->take(6)
                ->get();

            $monthlyFinance = $this->getMonthlyFinance(null);

            $museumRevenueDistribution = [
                'labels' => $museumPerformances->pluck('name')->toArray(),
                'data' => $museumPerformances->pluck('revenue')->toArray(),
            ];

            $monthStart = Carbon::now()->startOfMonth();
            $monthEnd = Carbon::now()->endOfMonth();

            $currentMonthMuseumRevenue = [
                'month_label' => Carbon::now()->translatedFormat('F Y'),
                'labels' => $museumPerformances->pluck('name')->toArray(),
                'data' => $museumPerformances->map(function ($mp) use ($monthStart, $monthEnd) {
                    return (int) Transaction::where('payment_status', 'paid')
                        ->whereHas('booking', fn ($q) => $q->where('museum_id', $mp['id']))
                        ->whereBetween('created_at', [$monthStart, $monthEnd])
                        ->sum('total_amount');
                })->toArray(),
            ];

            return view('admin.dashboard', compact(
                'isSuperAdmin',
                'activeBroadcasts',
                'period',
                'periodLabel',
                'customStart',
                'customEnd',
                'totalMuseums',
                'activeMuseumsCount',
                'renovationMuseumsCount',
                'totalAdmins',
                'totalStaff',
                'totalVisitors',
                'totalRevenue',
                'platformFeeTotal',
                'museumsNetPayoutTotal',
                'totalTransactions',
                'paidTransactions',
                'pendingTransactions',
                'totalTicketsSold',
                'totalQrCodes',
                'museumPerformances',
                'recentTransactions',
                'monthlyFinance',
                'museumRevenueDistribution',
                'currentMonthMuseumRevenue'
            ));
        }

        // ======================================================================
        // STATISTIK ADMIN MUSEUM: FOKUS DATA OPERASIONAL, PENGUNJUNG & JADWAL
        // ======================================================================
        $museum = $museumId ? Museum::find($museumId) : null;

        $baseAdminTxQuery = Transaction::whereHas('booking', fn ($q) => $q->where('museum_id', $museumId))
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate]));

        // 1. Finansial Museum
        $totalRevenue = (int) (clone $baseAdminTxQuery)->where('payment_status', 'paid')->sum('total_amount');
        $totalTransactions = (clone $baseAdminTxQuery)->count();
        $paidTransactions = (clone $baseAdminTxQuery)->where('payment_status', 'paid')->count();
        $pendingTransactions = (clone $baseAdminTxQuery)->where('payment_status', 'pending')->count();

        // 2. Tiket Terjual (Total Pax)
        $totalTicketsSold = (int) Booking::where('museum_id', $museumId)
            ->whereHas('transactions', function ($q) use ($startDate, $endDate) {
                $q->where('payment_status', 'paid')
                    ->when($startDate && $endDate, fn ($tq) => $tq->whereBetween('created_at', [$startDate, $endDate]));
            })->sum(DB::raw('COALESCE(NULLIF(jumlah_anggota, 0), adult_qty + student_qty + child_qty, 1)'));

        // 3. Pengunjung Check-in (Scan QR Gate)
        $totalQrCodes = (int) Transaction::whereNotNull('used_at')
            ->whereHas('booking', fn ($q) => $q->where('museum_id', $museumId))
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('updated_at', [$startDate, $endDate]))
            ->sum(DB::raw('COALESCE(NULLIF(scanned_pax, 0), 1)'));

        $todayVisitors = (int) Transaction::whereNotNull('used_at')
            ->whereHas('booking', fn ($q) => $q->where('museum_id', $museumId))
            ->whereDate('updated_at', Carbon::today())
            ->sum(DB::raw('COALESCE(NULLIF(scanned_pax, 0), 1)'));

        // 4. Jadwal Kedatangan Pengunjung Hari Ini & Mendatang (Poin 1 & 3)
        $todayScheduledPax = (int) Booking::where('museum_id', $museumId)
            ->whereDate('visit_date', Carbon::today())
            ->whereNotIn('status', ['cancelled', 'failed'])
            ->sum('jumlah_anggota');

        $upcomingArrivals = Booking::with(['user', 'transactions' => fn ($q) => $q->latest()])
            ->where('museum_id', $museumId)
            ->whereNotIn('status', ['cancelled', 'failed'])
            ->whereDate('visit_date', '>=', Carbon::today())
            ->orderBy('visit_date', 'asc')
            ->orderBy('created_at', 'asc')
            ->take(6)
            ->get();

        // 5. Transaksi Masuk Terkini
        $recentTransactions = Transaction::with(['booking.user', 'booking.museum'])
            ->whereHas('booking', fn ($q) => $q->where('museum_id', $museumId))
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate]))
            ->latest()
            ->take(5)
            ->get();

        // 6. Tren Pendapatan & Transaksi Bulanan
        $monthlyTransactions = $this->getMonthlyTransactions($museumId);
        $adminMonthlyFinance = $this->getMonthlyFinance($museumId);

        // 7. Distribusi Rating Ulasan Pengunjung
        $reviewCountsByRating = Review::where('museum_id', $museumId)
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate]))
            ->selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');

        $reviewDistribution = [
            'labels' => ['Bintang 5', 'Bintang 4', 'Bintang 3', 'Bintang 2', 'Bintang 1'],
            'data' => [
                (int) ($reviewCountsByRating[5] ?? 0),
                (int) ($reviewCountsByRating[4] ?? 0),
                (int) ($reviewCountsByRating[3] ?? 0),
                (int) ($reviewCountsByRating[2] ?? 0),
                (int) ($reviewCountsByRating[1] ?? 0),
            ],
        ];

        // Ringkasan tambahan ringkas
        $totalTicketsCount = Ticket::where('museum_id', $museumId)->count();
        $totalGalleriesCount = MuseumGallery::where('museum_id', $museumId)->count();
        $totalReviewsCount = Review::where('museum_id', $museumId)->count();
        $averageRating = $totalReviewsCount > 0 ? round((float) Review::where('museum_id', $museumId)->avg('rating'), 1) : 0;

        return view('admin.dashboard', compact(
            'isSuperAdmin',
            'activeBroadcasts',
            'period',
            'periodLabel',
            'customStart',
            'customEnd',
            'museum',
            'totalTicketsSold',
            'totalRevenue',
            'paidTransactions',
            'pendingTransactions',
            'totalTransactions',
            'totalQrCodes',
            'todayVisitors',
            'todayScheduledPax',
            'upcomingArrivals',
            'recentTransactions',
            'monthlyTransactions',
            'adminMonthlyFinance',
            'reviewDistribution',
            'totalTicketsCount',
            'totalGalleriesCount',
            'totalReviewsCount',
            'averageRating'
        ));
    }

    /**
     * Resolusi rentang tanggal untuk filter analytics.
     */
    private function resolveDateRange(string $period, ?string $customStart, ?string $customEnd): array
    {
        switch ($period) {
            case 'today':
                return [
                    Carbon::today()->startOfDay(),
                    Carbon::today()->endOfDay(),
                    'Hari Ini ('.Carbon::today()->translatedFormat('d M Y').')',
                ];
            case 'this_week':
                return [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek(),
                    'Minggu Ini ('.Carbon::now()->startOfWeek()->format('d M').' - '.Carbon::now()->endOfWeek()->format('d M Y').')',
                ];
            case 'this_month':
                return [
                    Carbon::now()->startOfMonth(),
                    Carbon::now()->endOfMonth(),
                    'Bulan Ini ('.Carbon::now()->translatedFormat('F Y').')',
                ];
            case 'this_year':
                return [
                    Carbon::now()->startOfYear(),
                    Carbon::now()->endOfYear(),
                    'Tahun Ini ('.Carbon::now()->year.')',
                ];
            case 'custom':
                if ($customStart && $customEnd) {
                    $start = Carbon::parse($customStart)->startOfDay();
                    $end = Carbon::parse($customEnd)->endOfDay();

                    return [
                        $start,
                        $end,
                        'Periode '.$start->translatedFormat('d M Y').' s/d '.$end->translatedFormat('d M Y'),
                    ];
                }

                return [null, null, 'Semua Waktu'];
            default:
                return [null, null, 'Semua Waktu'];
        }
    }

    /**
     * Ambil data transaksi 6 bulan terakhir (rolling).
     */
    private function getMonthlyTransactions(?int $museumId = null): array
    {
        $labels = [];
        $data = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);

            $labels[] = $month->translatedFormat('M Y');

            $query = Transaction::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month);

            if ($museumId) {
                $query->whereHas('booking', fn ($q) => $q->where('museum_id', $museumId));
            }

            $data[] = $query->count();
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    /**
     * Ambil data tren finansial 6 bulan terakhir: Omzet Bruto vs Fee Hak Itihasa (5%) vs Hak Bersih Museum (95%).
     */
    private function getMonthlyFinance(?int $museumId = null): array
    {
        $labels = [];
        $grossData = [];
        $feeData = [];
        $netData = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);

            $labels[] = $month->translatedFormat('M Y');

            $query = Transaction::where('payment_status', 'paid')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month);

            if ($museumId) {
                $query->whereHas('booking', fn ($q) => $q->where('museum_id', $museumId));
            }

            $gross = (int) $query->sum('total_amount');
            $fee = (int) round($gross * self::PLATFORM_FEE_RATE);
            $net = $gross - $fee;

            $grossData[] = $gross;
            $feeData[] = $fee;
            $netData[] = $net;
        }

        return [
            'labels' => $labels,
            'gross' => $grossData,
            'fee' => $feeData,
            'net' => $netData,
        ];
    }
}
