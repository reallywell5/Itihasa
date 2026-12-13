<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Broadcast;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $staffMuseumId = $user->museum_id;
        $today = Carbon::today();

        $baseQuery = Transaction::when($staffMuseumId, function ($query) use ($staffMuseumId) {
            $query->whereHas('booking', function ($bq) use ($staffMuseumId) {
                $bq->where('museum_id', $staffMuseumId);
            });
        });

        // Akumulasi total fisik pengunjung hari ini (termasuk tiket rombongan & kasir POS)
        $todayVisitors = (int) (clone $baseQuery)
            ->whereDate('updated_at', $today)
            ->where(function ($q) {
                $q->whereNotNull('used_at')
                    ->orWhere('scanned_pax', '>', 0);
            })
            ->sum(DB::raw('COALESCE(NULLIF(scanned_pax, 0), 1)'));

        // Uang tunai loket yang diterima hari ini pada shift berjalan
        $cashQuery = Transaction::where('payment_status', 'paid')
            ->whereDate('created_at', $today)
            ->whereIn('payment_method', ['cash', 'tunai', 'loket', 'manual']);

        if ($staffMuseumId) {
            $cashQuery->where(function ($q) use ($user, $staffMuseumId) {
                $q->where('scanned_by_user_id', $user->id)
                    ->orWhereHas('booking', fn ($bq) => $bq->where('museum_id', $staffMuseumId));
            });
        }

        $todayCashCollected = (int) $cashQuery->sum('total_amount');

        // Daftar kedatangan pengunjung yang dijadwalkan khusus hari ini
        $todayArrivals = Booking::with(['user', 'transactions' => fn ($q) => $q->latest()])
            ->when($staffMuseumId, fn ($q) => $q->where('museum_id', $staffMuseumId))
            ->whereDate('visit_date', $today)
            ->whereNotIn('status', ['cancelled', 'failed'])
            ->orderBy('time_slot')
            ->orderBy('created_at')
            ->take(10)
            ->get();

        // Tiket yang lunas dan siap dipindai di gate
        $validQr = (clone $baseQuery)
            ->where('payment_status', 'paid')
            ->whereNull('used_at')
            ->count();

        // Tiket belum lunas / pending
        $pendingTickets = (clone $baseQuery)
            ->where('payment_status', '!=', 'paid')
            ->count();

        $recentTransactions = (clone $baseQuery)->with([
            'booking.user',
            'booking.museum',
        ])
            ->whereNotNull('used_at')
            ->orderByDesc('used_at')
            ->take(5)
            ->get();

        $activeBroadcasts = Broadcast::active()
            ->forRole('staff')
            ->latest()
            ->get();

        return view('petugas.dashboard', compact(
            'todayVisitors',
            'todayCashCollected',
            'todayArrivals',
            'validQr',
            'pendingTickets',
            'recentTransactions',
            'activeBroadcasts'
        ));
    }
}
