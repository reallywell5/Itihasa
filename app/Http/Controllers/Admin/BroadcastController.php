<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Broadcast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class BroadcastController extends Controller
{
    /**
     * Tampilkan daftar broadcast sesuai peran (Super Admin vs Admin Museum).
     */
    public function index()
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        // Auto-nonaktifkan seluruh broadcast yang telah melewati batas tanggal dan jam tayang
        Broadcast::where('is_active', true)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->update(['is_active' => false]);

        $hasMuseumId = Schema::hasColumn('broadcasts', 'museum_id');

        // PERAN 1: SUPER ADMIN (Broadcast Nasional kepada Admin Museum & Petugas Gate)
        if ($isSuperAdmin) {
            $broadcasts = Broadcast::with(['creator', 'museum'])
                ->when($hasMuseumId, fn ($q) => $q->whereNull('museum_id'))
                ->withCount('reads')
                ->latest()
                ->paginate(15);

            return view('admin.broadcasts.index', compact('broadcasts', 'isSuperAdmin', 'user'));
        }

        // PERAN 2: ADMIN MUSEUM (Pengumuman Resmi Museum kepada Pengunjung / Visitor)
        $broadcasts = Broadcast::with(['creator', 'museum'])
            ->when($hasMuseumId, fn ($q) => $q->where('museum_id', $user->museum_id))
            ->withCount('reads')
            ->latest()
            ->paginate(15);

        $activeCount = Broadcast::where('museum_id', $user->museum_id)->where('is_active', true)->count();
        $expiredCount = Broadcast::where('museum_id', $user->museum_id)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->count();
        $totalCount = Broadcast::where('museum_id', $user->museum_id)->count();

        return view('admin.museum-broadcasts.index', compact(
            'broadcasts',
            'isSuperAdmin',
            'user',
            'activeCount',
            'expiredCount',
            'totalCount'
        ));
    }

    /**
     * Tampilkan formulir pembuatan broadcast (Tampilan berbeda untuk Super Admin vs Admin Museum).
     */
    public function create()
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        if ($isSuperAdmin) {
            return view('admin.broadcasts.create', compact('isSuperAdmin', 'user'));
        }

        return view('admin.museum-broadcasts.create', compact('isSuperAdmin', 'user'));
    }

    /**
     * Tampilkan detail broadcast.
     */
    public function show(Broadcast $broadcast)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        if (! $isSuperAdmin && $broadcast->museum_id !== null && $broadcast->museum_id !== $user->museum_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat pengumuman museum lain.');
        }

        $broadcast->load(['creator', 'museum']);

        return view('admin.broadcasts.show', compact('broadcast', 'isSuperAdmin', 'user'));
    }

    /**
     * Simpan broadcast baru.
     * Super Admin -> target: admin & petugas gate (internal)
     * Admin Museum -> target: visitor / pengunjung (eksternal)
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        $rules = [
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'category' => 'nullable|string|in:operasional,kebijakan,pemeliharaan,tiket,darurat,umum',
            'urgency' => 'required|in:info,warning,danger,success',
            'display_type' => 'nullable|in:bell,banner,popup',
            'expires_at' => 'nullable|date',
            'is_active' => 'nullable|boolean',
        ];

        if ($isSuperAdmin) {
            $rules['target_role'] = 'required|in:all,admin,staff,super_admin';
        }

        $validated = $request->validate($rules, [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'message.required' => 'Isi pesan / pengumuman wajib diisi.',
            'urgency.required' => 'Tingkat urgensi wajib dipilih.',
        ]);

        $validated['category'] = $validated['category'] ?? 'umum';
        $validated['display_type'] = $validated['display_type'] ?? 'banner';
        $validated['created_by_user_id'] = $user->id;
        $validated['is_active'] = $request->has('is_active') ? (bool) $request->is_active : true;
        $validated['expires_at'] = ! empty($validated['expires_at']) ? $validated['expires_at'] : null;

        if ($isSuperAdmin) {
            // Super Admin: pengumuman internal sistem ke admin & petugas
            $validated['museum_id'] = null;
            $validated['target_role'] = $validated['target_role'] ?? 'all';
        } else {
            // Admin Museum: pengumuman lokal museum kepada pengunjung
            $validated['museum_id'] = $user->museum_id;
            $validated['target_role'] = 'visitor';
        }

        Broadcast::create($validated);

        return redirect()->route('admin.broadcasts.index')
            ->with('success', $isSuperAdmin
                ? 'Pengumuman resmi Super Admin berhasil dikirim ke Admin dan Petugas.'
                : 'Pengumuman resmi museum kepada pengunjung berhasil diterbitkan.');
    }

    /**
     * Tampilkan formulir edit broadcast.
     */
    public function edit(Broadcast $broadcast)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        if (! $isSuperAdmin && $broadcast->museum_id !== $user->museum_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengubah pengumuman ini.');
        }

        if ($isSuperAdmin) {
            return view('admin.broadcasts.edit', compact('broadcast', 'isSuperAdmin', 'user'));
        }

        return view('admin.museum-broadcasts.edit', compact('broadcast', 'isSuperAdmin', 'user'));
    }

    /**
     * Perbarui pengumuman broadcast.
     */
    public function update(Request $request, Broadcast $broadcast)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        if (! $isSuperAdmin && $broadcast->museum_id !== $user->museum_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengubah pengumuman ini.');
        }

        $rules = [
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'category' => 'nullable|string|in:operasional,kebijakan,pemeliharaan,tiket,darurat,umum',
            'urgency' => 'required|in:info,warning,danger,success',
            'display_type' => 'nullable|in:bell,banner,popup',
            'expires_at' => 'nullable|date',
            'is_active' => 'nullable|boolean',
        ];

        if ($isSuperAdmin) {
            $rules['target_role'] = 'required|in:all,admin,staff,super_admin';
        }

        $validated = $request->validate($rules, [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'message.required' => 'Isi pesan / pengumuman wajib diisi.',
            'urgency.required' => 'Tingkat urgensi wajib dipilih.',
        ]);

        $validated['category'] = $validated['category'] ?? 'umum';
        $validated['display_type'] = $validated['display_type'] ?? 'banner';
        $validated['is_active'] = $request->has('is_active') ? (bool) $request->is_active : false;
        $validated['expires_at'] = ! empty($validated['expires_at']) ? $validated['expires_at'] : null;

        if ($isSuperAdmin) {
            $validated['museum_id'] = null;
            $validated['target_role'] = $validated['target_role'] ?? 'all';
        } else {
            $validated['museum_id'] = $user->museum_id;
            $validated['target_role'] = 'visitor';
        }

        $broadcast->update($validated);

        return redirect()->route('admin.broadcasts.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    /**
     * Hapus pengumuman broadcast.
     */
    public function destroy(Broadcast $broadcast)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        if (! $isSuperAdmin && $broadcast->museum_id !== $user->museum_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus pengumuman ini.');
        }

        $broadcast->delete();

        return redirect()->route('admin.broadcasts.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    /**
     * Toggle status aktif/nonaktif pengumuman.
     */
    public function toggle(Broadcast $broadcast)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        if (! $isSuperAdmin && $broadcast->museum_id !== $user->museum_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengubah status pengumuman ini.');
        }

        if (! $broadcast->is_active && $broadcast->isExpired()) {
            return back()->with('error', 'Pengumuman ini tidak dapat diaktifkan kembali karena telah melewati masa berlaku. Silakan perpanjang tanggal kedaluwarsa melalui menu Edit.');
        }

        $broadcast->update([
            'is_active' => ! $broadcast->is_active,
        ]);

        $statusText = $broadcast->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Pengumuman berhasil {$statusText}.");
    }
}
