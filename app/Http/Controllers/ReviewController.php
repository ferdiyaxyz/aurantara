<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Tambah Review
     */
    public function store(Request $request)
    {
        $request->validate([
            'parfum_id' => 'required|exists:parfum,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required'
        ]);

        $review = Review::create([
            'user_id' => Auth::id(),
            'parfum_id' => $request->parfum_id,
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Review berhasil ditambahkan',
            'data' => $review
        ], 201);
    }

    /**
     * Semua Review
     */
    public function index()
    {
        $reviews = Review::with(['user', 'parfum'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $reviews
        ]);
    }

    /**
     * Review Berdasarkan Parfum
     */
    public function getByParfum($id)
    {
        $reviews = Review::with('user')
            ->where('parfum_id', $id)
            ->latest()
            ->get()
            ->map(function ($review) {
                $review->is_owner =
                    Auth::check() &&
                    Auth::id() == $review->user_id;

                return $review;
            });

        return response()->json([
            'success' => true,
            'total_review' => $reviews->count(),
            'data' => $reviews
        ]);
    }

    /**
     * Detail Review
     */
    public function show($id)
    {
        $review = Review::with(['user', 'parfum'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $review
        ]);
    }

    /**
     * Update Review
     */
    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        if ($review->user_id != Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses'
            ], 403);
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required'
        ]);

        $review->update([
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Review berhasil diperbarui',
            'data' => $review
        ]);
    }

    /**
     * Hapus Review
     */
    public function destroy($id)
    {
        $review = Review::findOrFail($id);

        if (
            Auth::id() != $review->user_id &&
            Auth::user()->role != 'admin'
        ) {

            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses'
            ], 403);
        }

        $review->delete();

        return response()->json([
            'success' => true,
            'message' => 'Review berhasil dihapus'
        ]);
    }

    /**
     * Rating Rata-rata Parfum
     */
    public function getRating($id)
    {
        $avgRating = Review::where('parfum_id', $id)
            ->avg('rating');

        $totalReview = Review::where('parfum_id', $id)
            ->count();

        return response()->json([
            'success' => true,
            'rating_rata_rata' => round($avgRating, 1),
            'total_review' => $totalReview
        ]);
    }
}
