<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with([
                'user:id,name,email',
                'product:id,name,price',
            ])
            ->orderByDesc('created_at')
            ->paginate(10);

        return response()->json($reviews);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'    => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string|max:1000',
        ]);

        $review = Review::create($validated);

        return response()->json(
            $review->load(['user:id,name,email', 'product:id,name,price']),
            201
        );
    }

    public function show(Review $review)
    {
        return response()->json(
            $review->load(['user:id,name,email', 'product:id,name,price'])
        );
    }

    public function update(Request $request, Review $review)
    {
        $validated = $request->validate([
            'rating'  => 'sometimes|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $review->update($validated);

        return response()->json(
            $review->load(['user:id,name,email', 'product:id,name,price'])
        );
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return response()->json(['message' => 'Review deleted successfully.']);
    }
}
