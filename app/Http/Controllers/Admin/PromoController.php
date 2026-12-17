<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Museum;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PromoController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        // Hapus otomatis promo yang sudah kedaluwarsa lebih dari 1 bulan
        Promo::purgeExpiredOverOneMonth();

        // Nonaktifkan otomatis promo yang sudah melewati tanggal berakhir
        Promo::whereDate('end_date', '<', now()->toDateString())
            ->where('is_active', true)
            ->update(['is_active' => false]);

        $promos = Promo::with('museum')
            ->when(! $isSuperAdmin, function ($query) use ($user) {
                $query->where('museum_id', $user->museum_id);
            })
            ->when($isSuperAdmin, function ($query) {
                $query->orderByRaw('museum_id IS NOT NULL');
            })
            ->latest()
            ->paginate(15);

        $museums = $isSuperAdmin ? Museum::orderBy('name')->get() : collect();

        return view('admin.promos.index', compact('promos', 'museums', 'isSuperAdmin'));
    }

    public function store(Request $request)
    {
        $payload = $this->validateAndBuildPayload($request);
        if (! is_array($payload)) {
            return $payload;
        }

        $payload['is_active'] = true;
        Promo::create($payload);

        return redirect()
            ->route('admin.promos.index')
            ->with('success', "Kode promo {$payload['code']} berhasil dibuat.");
    }

    public function edit(Promo $promo)
    {
        $this->authorizePromo($promo);
        $isSuperAdmin = Auth::user()->isSuperAdmin();
        $museums = $isSuperAdmin ? Museum::orderBy('name')->get() : collect();

        return view('admin.promos.edit', compact('promo', 'museums', 'isSuperAdmin'));
    }

    public function update(Request $request, Promo $promo)
    {
        $this->authorizePromo($promo);

        $payload = $this->validateAndBuildPayload($request, $promo);
        if (! is_array($payload)) {
            return $payload;
        }

        $payload['is_active'] = $request->boolean('is_active');
        $promo->update($payload);

        return redirect()
            ->route('admin.promos.index')
            ->with('success', "Kode promo {$payload['code']} berhasil diperbarui.");
    }

    public function toggle(Promo $promo)
    {
        $this->authorizePromo($promo);

        if (! $promo->is_active && $promo->isExpired()) {
            return redirect()
                ->route('admin.promos.edit', $promo->id)
                ->with('error', "Promo {$promo->code} sudah kedaluwarsa. Perpanjang tanggal berakhir sebelum mengaktifkannya kembali.");
        }

        $promo->update(['is_active' => ! $promo->is_active]);

        $status = $promo->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.promos.index')
            ->with('success', "Promo {$promo->code} berhasil {$status}.");
    }

    public function destroy(Promo $promo)
    {
        $this->authorizePromo($promo);

        $promo->delete();

        return redirect()
            ->route('admin.promos.index')
            ->with('success', 'Kode promo berhasil dihapus.');
    }

    private function authorizePromo(Promo $promo): void
    {
        $user = Auth::user();
        abort_if(! $user->isSuperAdmin() && $promo->museum_id !== $user->museum_id, 403, 'Anda tidak memiliki akses untuk mengelola promo ini.');
    }

    private function validateAndBuildPayload(Request $request, ?Promo $ignorePromo = null)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();
        $museumId = $isSuperAdmin ? ($request->filled('museum_id') ? $request->museum_id : null) : $user->museum_id;

        $request->validate([
            'code' => 'required|string|max:20',
            'title' => 'required|string|max:100',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|integer|min:1',
            'min_total_price' => 'nullable|integer|min:0',
            'max_discount' => 'nullable|integer|min:1',
            'quota' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_active' => 'nullable|boolean',
        ], [
            'code.required' => 'Kode promo wajib diisi.',
            'title.required' => 'Judul promo wajib diisi.',
            'discount_value.required' => 'Nilai diskon wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal berakhir tidak boleh sebelum tanggal mulai.',
        ]);

        $code = Str::upper(preg_replace('/[^A-Za-z0-9]/', '', $request->code));

        $exists = Promo::where('code', $code)
            ->when($ignorePromo, fn ($q) => $q->where('id', '!=', $ignorePromo->id))
            ->when($museumId, fn ($q) => $q->where('museum_id', $museumId), fn ($q) => $q->whereNull('museum_id'))
            ->exists();

        if ($exists) {
            return back()->withErrors(['code' => "Kode promo \"{$code}\" sudah digunakan."])->withInput();
        }

        return [
            'museum_id' => $museumId,
            'code' => $code,
            'title' => $request->title,
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'min_total_price' => $request->input('min_total_price', 0) ?? 0,
            'max_discount' => $request->discount_type === 'percent' ? $request->max_discount : null,
            'quota' => $request->quota,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ];
    }
}
