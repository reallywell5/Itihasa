<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Museum;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    /**
     * Tampilkan jadwal kunjungan dan kesiapan tempat (Hari Ini, Besok, & Mendatang).
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        $museum = null;
        if (! $isSuperAdmin && $user->museum_id) {
            $museum = Museum::find($user->museum_id);
        }

        $datePreset = $request->input('preset', 'today');
        $customDate = $request->input('date');

        if ($customDate) {
            $selectedDate = Carbon::parse($customDate)->toDateString();
            $datePreset = 'custom';
        } elseif ($datePreset === 'tomorrow') {
            $selectedDate = Carbon::tomorrow()->toDateString();
        } elseif ($datePreset === 'all') {
            $selectedDate = null;
        } else {
            $selectedDate = Carbon::today()->toDateString();
            $datePreset = 'today';
        }

        $baseQuery = Booking::with(['museum', 'user', 'transactions'])
            ->whereNotIn('status', ['cancelled', 'failed'])
            ->when(! $isSuperAdmin, function ($q) use ($user) {
                $q->where('museum_id', $user->museum_id);
            });

        // 4 KPI Jadwal Operasional
        $todayPax = (clone $baseQuery)
            ->whereDate('visit_date', Carbon::today()->toDateString())
            ->sum('jumlah_anggota');

        $tomorrowPax = (clone $baseQuery)
            ->whereDate('visit_date', Carbon::tomorrow()->toDateString())
            ->sum('jumlah_anggota');

        $todayGroupsCount = (clone $baseQuery)
            ->whereDate('visit_date', Carbon::today()->toDateString())
            ->where('is_rombongan', true)
            ->count();

        $totalUpcomingBookings = (clone $baseQuery)
            ->whereDate('visit_date', '>=', Carbon::today()->toDateString())
            ->count();

        $bookings = (clone $baseQuery)
            ->when($selectedDate, function ($q) use ($selectedDate) {
                $q->whereDate('visit_date', $selectedDate);
            })
            ->when($request->filled('slot'), function ($q) use ($request) {
                $q->where('time_slot', $request->slot);
            })
            ->when($request->filled('type'), function ($q) use ($request) {
                if ($request->type === 'rombongan') {
                    $q->where('is_rombongan', true);
                } elseif ($request->type === 'individu') {
                    $q->where('is_rombongan', false);
                }
            })
            ->orderBy('visit_date', 'asc')
            ->orderBy('time_slot', 'asc')
            ->orderBy('created_at', 'asc')
            ->paginate(15)
            ->withQueryString();

        $timeSlots = $museum ? $museum->getTimeSlots() : Museum::defaultTimeSlots();

        return view('admin.schedules.index', compact(
            'bookings',
            'isSuperAdmin',
            'user',
            'museum',
            'selectedDate',
            'datePreset',
            'todayPax',
            'tomorrowPax',
            'todayGroupsCount',
            'totalUpcomingBookings',
            'timeSlots'
        ));
    }

    /**
     * Cetak Lembar Briefing & Jadwal Kunjungan Resmi untuk Tim Operasional Gate / Pemandu.
     */
    public function print(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        $museum = null;
        if (! $isSuperAdmin && $user->museum_id) {
            $museum = Museum::find($user->museum_id);
        }

        $date = $request->input('date', Carbon::today()->toDateString());

        $bookings = Booking::with(['museum', 'user', 'transactions'])
            ->whereNotIn('status', ['cancelled', 'failed'])
            ->whereDate('visit_date', $date)
            ->when(! $isSuperAdmin, function ($q) use ($user) {
                $q->where('museum_id', $user->museum_id);
            })
            ->orderBy('time_slot', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

        $totalPax = $bookings->sum('jumlah_anggota');
        $groupBookings = $bookings->where('is_rombongan', true);
        $individualBookings = $bookings->where('is_rombongan', false);

        return view('admin.schedules.print', compact(
            'bookings',
            'isSuperAdmin',
            'user',
            'museum',
            'date',
            'totalPax',
            'groupBookings',
            'individualBookings'
        ));
    }
}
