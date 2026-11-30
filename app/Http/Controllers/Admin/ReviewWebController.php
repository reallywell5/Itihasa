<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class ReviewWebController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        $baseQuery = Review::query()
            ->when(! $isSuperAdmin, function ($query) use ($user) {
                $query->where('museum_id', $user->museum_id);
            });

        $hasIsHidden = Schema::hasColumn('reviews', 'is_hidden');

        $totalCount = (clone $baseQuery)->count();
        $reportedCount = (clone $baseQuery)->has('reports')->count();
        $hiddenCount = $hasIsHidden ? (clone $baseQuery)->where('is_hidden', true)->count() : 0;
        $avgRating = round((clone $baseQuery)->avg('rating') ?? 0, 1);

        $filter = $request->get('filter', 'all'); // 'all', 'reported', 'hidden'

        $reviews = (clone $baseQuery)
            ->with(['user', 'museum', 'reports.user'])
            ->withCount('reports')
            ->when($filter === 'reported', fn ($q) => $q->has('reports'))
            ->when($filter === 'hidden' && $hasIsHidden, fn ($q) => $q->where('is_hidden', true))
            ->orderByDesc('reports_count')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        if ($isSuperAdmin) {
            $totalMuseumsWithReviews = Review::distinct('museum_id')->count('museum_id');

            return view('admin.reviews.superadmin', compact(
                'reviews',
                'filter',
                'totalCount',
                'reportedCount',
                'hiddenCount',
                'avgRating',
                'totalMuseumsWithReviews',
                'isSuperAdmin'
            ));
        }

        return view('admin.reviews.admin', compact(
            'reviews',
            'filter',
            'totalCount',
            'reportedCount',
            'hiddenCount',
            'avgRating',
            'isSuperAdmin'
        ));
    }

    /**
     * Submit or update an official admin reply to a review.
     */
    public function reply(Request $request, Review $review)
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            abort(403, 'Hanya Admin Museum yang dapat memberikan tanggapan resmi atas ulasan museumnya.');
        }

        if ($review->museum_id !== $user->museum_id) {
            abort(403, 'Anda tidak memiliki akses untuk menanggapi ulasan museum ini.');
        }

        $request->validate([
            'admin_reply' => 'required|string|max:1000',
        ], [
            'admin_reply.required' => 'Tanggapan resmi wajib diisi.',
            'admin_reply.max' => 'Tanggapan maksimal 1000 karakter.',
        ]);

        $review->update([
            'admin_reply' => $request->admin_reply,
            'admin_replied_at' => now(),
        ]);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Tanggapan resmi berhasil dipublikasikan.');
    }

    /**
     * Delete an official admin reply.
     */
    public function destroyReply(Review $review)
    {
        $user = Auth::user();

        if ($user->isSuperAdmin() || $review->museum_id !== $user->museum_id) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus tanggapan ulasan ini.');
        }

        $review->update([
            'admin_reply' => null,
            'admin_replied_at' => null,
        ]);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Tanggapan resmi berhasil dihapus.');
    }

    public function destroy(Review $review)
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            abort(403, 'Super Admin hanya memiliki hak pemantauan. Penghapusan ulasan merupakan wewenang Admin Museum.');
        }

        if ($review->museum_id !== $user->museum_id) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus ulasan museum ini.');
        }

        $review->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Ulasan berhasil dihapus.');
    }

    /**
     * Fitur Pusat Moderasi: Abaikan Laporan Pengunjung (Review Reports Moderation).
     */
    public function dismissReports(Review $review)
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            abort(403, 'Super Admin hanya memiliki hak pemantauan. Moderasi ulasan merupakan wewenang Admin Museum.');
        }

        if ($review->museum_id !== $user->museum_id) {
            abort(403, 'Anda tidak memiliki akses untuk memoderasi ulasan museum ini.');
        }

        $review->reports()->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Seluruh laporan pengunjung untuk ulasan ini telah diabaikan dan dibersihkan.');
    }

    /**
     * Fitur Pusat Moderasi: Sembunyikan Sementara / Tampilkan Kembali Ulasan.
     */
    public function toggleHide(Review $review)
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            abort(403, 'Super Admin hanya memiliki hak pemantauan. Moderasi ulasan merupakan wewenang Admin Museum.');
        }

        if ($review->museum_id !== $user->museum_id) {
            abort(403, 'Anda tidak memiliki akses untuk memoderasi ulasan museum ini.');
        }

        $review->update([
            'is_hidden' => ! $review->is_hidden,
        ]);

        $statusText = $review->is_hidden
            ? 'Ulasan berhasil disembunyikan sementara dari ruang publik museum.'
            : 'Ulasan berhasil ditampilkan kembali ke ruang publik.';

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', $statusText);
    }
}
