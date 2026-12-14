<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Museum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MuseumWebController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $totalMuseums = Museum::count();
        $totalActive = Museum::where(function ($q) {
            $q->where('status', 'active')->orWhereNull('status');
        })->count();
        $totalRenovation = Museum::where('status', 'renovation')->count();
        $totalInactive = Museum::where('status', 'inactive')->count();

        $museums = Museum::query()
            ->with(['adminUser'])
            ->withCount(['tickets', 'reviews'])
            ->when(! $user->isSuperAdmin(), function ($query) use ($user) {
                $query->where('id', $user->museum_id);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category', $request->category);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.museums.index', compact(
            'museums',
            'totalMuseums',
            'totalActive',
            'totalRenovation',
            'totalInactive'
        ));
    }

    public function create()
    {
        if (! auth()->user()->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin yang dapat menambahkan museum baru.');
        }

        return view('admin.museums.create');
    }

    public function store(Request $request)
    {
        if (! auth()->user()->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin yang dapat menambahkan museum baru.');
        }

        $validated = $this->validateMuseum($request);

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            if ($file->isValid()) {
                $path = $file->store('museums', 'public');
                $validated['image'] = $path;
            } else {
                return back()
                    ->withErrors(['image' => 'File gambar tidak valid atau rusak.'])
                    ->withInput();
            }
        }

        $validated['operational_hours'] = $this->normalizeSchedule($request->input('operational_hours', []));

        if ($request->has('time_slots')) {
            $rawSlots = $request->input('time_slots', []);
            $normalizedSlots = [];

            if (is_array($rawSlots)) {
                foreach ($rawSlots as $slot) {
                    $start = trim($slot['start'] ?? '');
                    $end = trim($slot['end'] ?? '');
                    $label = trim($slot['label'] ?? '');
                    $desc = trim($slot['description'] ?? '');

                    if ($start !== '' && $end !== '') {
                        $normalizedSlots[] = [
                            'label' => $label !== '' ? $label : 'Sesi '.$start,
                            'start' => $start,
                            'end' => $end,
                            'time' => "{$start} - {$end}",
                            'description' => $desc,
                        ];
                    }
                }
            }

            $validated['time_slots'] = ! empty($normalizedSlots) ? $normalizedSlots : null;
        }

        Museum::create($validated);

        return redirect()
            ->route('museums.index')
            ->with('success', 'Museum berhasil ditambahkan');
    }

    public function show(Museum $museum)
    {
        return redirect()->route('museum.detail', $museum->id);
    }

    public function edit(Museum $museum)
    {
        $user = auth()->user();
        if (! $user->isSuperAdmin() && $museum->id !== $user->museum_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit museum ini.');
        }

        return view('admin.museums.edit', compact('museum'));
    }

    public function update(Request $request, Museum $museum)
    {
        $user = auth()->user();
        if (! $user->isSuperAdmin() && $museum->id !== $user->museum_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit museum ini.');
        }

        $validated = $this->validateMuseum($request);

        if ($request->hasFile('image')) {
            if ($museum->image && Storage::disk('public')->exists($museum->image)) {
                Storage::disk('public')->delete($museum->image);
            }

            $file = $request->file('image');
            if ($file->isValid()) {
                $path = $file->store('museums', 'public');
                $validated['image'] = $path;
            } else {
                return back()
                    ->withErrors(['image' => 'File gambar tidak valid atau rusak.'])
                    ->withInput();
            }
        }

        $validated['operational_hours'] = $this->normalizeSchedule($request->input('operational_hours', []));

        $museum->update($validated);

        return redirect()
            ->route('museums.index')
            ->with('success', 'Museum berhasil diperbarui');
    }

    public function destroy(Museum $museum)
    {
        if (! auth()->user()->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin yang dapat menghapus museum.');
        }

        $museumName = $museum->name;
        $museumId = $museum->id;

        if ($museum->image && Storage::disk('public')->exists($museum->image)) {
            Storage::disk('public')->delete($museum->image);
        }

        $museum->delete();

        AuditLog::record(
            'museum.deleted',
            "Menghapus museum {$museumName} (ID #{$museumId}).",
            'Museum',
            $museumId
        );

        return redirect()
            ->route('museums.index')
            ->with('success', 'Museum berhasil dihapus');
    }

    /**
     * Fitur C Super Admin: Kontrol Status Operasional & Kemitraan Museum
     */
    public function updateStatus(Request $request, Museum $museum)
    {
        if (! auth()->user()->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin yang dapat mengubah status operasional museum.');
        }

        $validated = $request->validate([
            'status' => 'required|in:active,renovation,inactive',
        ]);

        $oldStatus = $museum->status ?? 'active';
        $museum->update(['status' => $validated['status']]);

        $statusLabels = [
            'active' => 'Aktif & Beroperasi',
            'renovation' => 'Tutup Sementara / Renovasi',
            'inactive' => 'Nonaktif / Kemitraan Ditangguhkan',
        ];

        $label = $statusLabels[$validated['status']] ?? $validated['status'];

        AuditLog::record(
            'museum.status_updated',
            "Mengubah status museum {$museum->name} dari {$oldStatus} menjadi {$validated['status']}.",
            'Museum',
            $museum->id,
            ['from' => $oldStatus, 'to' => $validated['status']]
        );

        return back()->with('success', "Status operasional museum {$museum->name} berhasil diubah menjadi: {$label}.");
    }

    private function validateMuseum(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:museum,seni,budaya,alam,religius',
            'status' => 'nullable|in:active,renovation,inactive',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'opening_time' => 'nullable',
            'closing_time' => 'nullable',
            'facilities' => 'nullable|array',
            'facilities.*' => 'required|string|max:100',
            'operational_hours' => 'required|array',
            'operational_hours.*.sessions' => 'nullable|array|max:2',
            'operational_hours.*.sessions.*.open' => 'nullable|date_format:H:i',
            'operational_hours.*.sessions.*.close' => 'nullable|date_format:H:i|after:operational_hours.*.sessions.*.open',
            'time_slots' => 'nullable|array',
            'time_slots.*.label' => 'nullable|string|max:100',
            'time_slots.*.start' => 'nullable|string|max:10',
            'time_slots.*.end' => 'nullable|string|max:10',
            'time_slots.*.description' => 'nullable|string|max:255',
        ]);
    }

    /**
     * Bersihkan input jadwal mentah dari form:
     * - checkbox 'closed' cuma terkirim kalau dicentang, jadi default-nya false
     * - buang sesi yang kosong (open/close gak keisi keduanya)
     * - pastikan semua 7 hari selalu ada di hasil akhir, meski gak ada di input
     */
    private function normalizeSchedule(array $rawSchedule): array
    {
        $normalized = [];

        foreach (Museum::dayKeys() as $dayKey) {
            $dayInput = $rawSchedule[$dayKey] ?? [];
            $isClosed = isset($dayInput['closed']);

            $sessions = [];
            if (! $isClosed) {
                foreach (($dayInput['sessions'] ?? []) as $session) {
                    $open = $session['open'] ?? null;
                    $close = $session['close'] ?? null;

                    if ($open && $close) {
                        $sessions[] = ['open' => $open, 'close' => $close];
                    }
                }
            }

            // Kalau ternyata gak ada sesi valid sama sekali (semua kosong), anggap libur
            if (empty($sessions)) {
                $isClosed = true;
            }

            $normalized[$dayKey] = [
                'closed' => $isClosed,
                'sessions' => $isClosed ? [] : array_slice($sessions, 0, 2),
            ];
        }

        return $normalized;
    }
}
