<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::orderBy('ngaydanhgia','desc')->get();

        return view('admin.review.index', compact('reviews'));
    }

    public function approve($id)
    {
        $review = Review::findOrFail($id);

        $review->update([
            'trangthai' => 1
        ]);

        return back()->with('success','Đã duyệt bình luận');
    }

    public function destroy($id)
    {
        Review::findOrFail($id)->delete();

        return back()->with('success','Đã xóa bình luận');
    }
}