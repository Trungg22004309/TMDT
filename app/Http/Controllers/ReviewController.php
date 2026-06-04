<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, $id_sanpham)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'noidung' => 'required|string|max:1000',
        ]);

        Review::create([
            'id_sanpham' => $id_sanpham,
            'user_id' => Auth::id(),
            'sosao' => $request->rating,
            'noidung' => $request->noidung,
            'ngaydanhgia' => now(),
        ]);

        return redirect()->route('product.show',$id_sanpham)->with('success','Cảm ơn bạn đã gửi đánh giá!');
    }
}
