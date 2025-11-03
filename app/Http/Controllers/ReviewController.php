<?php

namespace App\Http\Controllers;

use App\Models\Haircut;
use App\Models\Review;
use App\Http\Requests\StoreReviewRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index', 'show']);
    }

    public function index(Request $request)
    {
        $query = Review::with(['user', 'haircut']);

        if ($request->has('haircut_id')) {
            $query->where('haircut_id', $request->haircut_id);
        }

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('rating')) {
            $query->where('rating', $request->rating);
        }

        $reviews = $query->orderBy('created_at', 'desc')
                        ->paginate($request->get('per_page', 15));

        return response()->json($reviews);
    }

    public function store(StoreReviewRequest $request, Haircut $haircut)
    {
        $user = $request->user();

        if ($user->hasReviewed($haircut)) {
            return response()->json([
                'message' => 'Ya has reseñado este corte'
            ], Response::HTTP_CONFLICT);
        }

        $review = $user->reviews()->create([
            'haircut_id' => $haircut->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        $review->load('user');

        return response()->json($review, Response::HTTP_CREATED);
    }

    public function show(Review $review)
    {
        $review->load(['user', 'haircut.images']);

        return response()->json($review);
    }

    public function update(Request $request, Review $review)
    {
        $this->authorize('update', $review);

        $request->validate([
            'rating' => 'sometimes|required|integer|between:1,5',
            'comment' => 'sometimes|nullable|string|max:1000',
        ]);

        $review->update($request->only(['rating', 'comment']));

        $review->load('user');

        return response()->json($review);
    }

    public function destroy(Review $review)
    {
        $this->authorize('delete', $review);

        $review->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    public function userReviews(Request $request)
    {
        $user = $request->user();
        
        $reviews = $user->reviews()
            ->with('haircut.images')
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json($reviews);
    }
}