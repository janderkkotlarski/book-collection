<?php

namespace App\Http\Controllers;

use App\Http\Resources\ReviewResource;
use App\Models\Review;
use App\Http\Requests\StoreReviewRequest;
use Illuminate\Http\Request;

function presentViews() {
    return ReviewResource::collection(Review::all());
}

class ReviewController extends Controller
{
    public function index() {
        return presentViews();
    }

    public function store(StoreReviewRequest $request) {
        Review::create($request->validated());
        return presentViews();
    }

    public function update(StoreReviewRequest $request, Review $review) {
        $review->update($request->validated());
        return presentViews();
    }

    public function destroy(Review $review) {
        $review->delete();
        return response()->json(['message' => 'Beoordeling succesvol verwijderd']);
    }
}
