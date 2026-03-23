<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use Illuminate\Http\Request;

class ProductReviewAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductReview::with(['product', 'user'])->latest();

        if ($request->filled('status')) {
            if ($request->input('status') === 'approved') {
                $query->where('is_approved', true);
            } elseif ($request->input('status') === 'pending') {
                $query->where('is_approved', false);
            }
        }

        if ($request->filled('q')) {
            $q = trim((string) $request->input('q'));
            $query->where(function ($inner) use ($q) {
                $inner->where('comment', 'like', '%' . $q . '%')
                    ->orWhere('name', 'like', '%' . $q . '%')
                    ->orWhere('email', 'like', '%' . $q . '%');
            });
        }

        $reviews = $query->paginate(25)->appends($request->query());

        return view('admin.product-reviews.index', compact('reviews'));
    }

    public function update(Request $request, ProductReview $review)
    {
        $request->validate([
            'is_approved' => 'required|boolean',
        ]);

        $approved = (bool) $request->boolean('is_approved');
        $review->update([
            'is_approved' => $approved,
            'approved_at' => $approved ? now() : null,
        ]);

        return back()->with('success', 'Yorum durumu güncellendi.');
    }

    public function destroy(ProductReview $review)
    {
        $review->delete();
        return back()->with('success', 'Yorum silindi.');
    }
}

