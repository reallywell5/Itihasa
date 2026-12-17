<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    public function store(Request $request, Booking $booking)
    {
        $user = auth()->user();
        abort_if($booking->user_id !== $user->id, 403, 'Booking ini bukan milik kamu.');

        $hasVisited = $booking->transactions()
            ->where('payment_status', 'paid')
            ->whereNotNull('used_at')
            ->exists();

        if (! $hasVisited) {
            return back()->with('error', 'Kamu hanya bisa memberi review setelah tiket digunakan.');
        }

        if ($booking->review()->exists()) {
            return back()->with('error', 'Booking ini sudah pernah kamu review.');
        }

        $validated = $this->validateReview($request);
        $photoPaths = $this->storeUploadedPhotos($request);

        Review::create([
            'user_id' => $user->id,
            'museum_id' => $booking->museum_id,
            'booking_id' => $booking->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'photos' => ! empty($photoPaths) ? $photoPaths : null,
        ]);

        return back()->with('success', 'Terima kasih atas review dan foto pengalaman kamu!');
    }

    public function update(Request $request, Review $review)
    {
        abort_if($review->user_id !== auth()->id(), 403, 'Ulasan ini bukan milik kamu.');

        $validated = $this->validateReview($request);
        $photoPaths = $review->photos ?? [];

        if ($request->boolean('delete_photos')) {
            foreach ($photoPaths as $oldPhoto) {
                Storage::disk('public')->delete($oldPhoto);
            }
            $photoPaths = [];
        }

        $photoPaths = $this->storeUploadedPhotos($request, $photoPaths);

        $review->update([
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'photos' => ! empty($photoPaths) ? $photoPaths : null,
        ]);

        return back()->with('success', 'Ulasan berhasil diperbarui!');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateReview(Request $request): array
    {
        return $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'photos' => 'nullable|array|max:3',
            'photos.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);
    }

    /**
     * @param  array<int, string>  $existingPaths
     * @return array<int, string>
     */
    private function storeUploadedPhotos(Request $request, array $existingPaths = []): array
    {
        if (! $request->hasFile('photos')) {
            return $existingPaths;
        }

        foreach ($request->file('photos') as $photo) {
            if (count($existingPaths) < 3 && $photo->isValid()) {
                $existingPaths[] = $photo->store('reviews', 'public');
            }
        }

        return $existingPaths;
    }
}
