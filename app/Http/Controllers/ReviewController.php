<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, $id_sanpham)
    {
        // 1. Kiểm tra tính hợp lệ của dữ liệu đầu vào (Cũ)
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'noidung' => 'required|string|max:1000',
        ]);

        // 2. VÁ LỖI LOGIC: Kiểm tra xem User này đã từng đánh giá sản phẩm này chưa
        $userId = Auth::id();
        $isAlreadyReviewed = Review::where('id_sanpham', $id_sanpham)
                                   ->where('user_id', $userId)
                                   ->exists(); // Hàm này trả về true nếu đã có bản ghi, false nếu chưa

        // Nếu đã tồn tại đánh giá, chặn đứng hành động và trả về thông báo lỗi
        if ($isAlreadyReviewed) {
            return redirect()->route('product.show', $id_sanpham)
                             ->with('error', 'Bạn đã đánh giá sản phẩm này rồi! Mỗi người dùng chỉ được đánh giá 1 lần.');
        }

        // 3. Nếu chưa từng đánh giá, hệ thống mới tiến hành tạo mới bản ghi (Cũ)
        Review::create([
            'id_sanpham' => $id_sanpham,
            'user_id' => $userId,
            'sosao' => $request->rating,
            'noidung' => $request->noidung,
            'ngaydanhgia' => now(),
            'trangthai' => 0
        ]);

        return redirect()->route('product.show', $id_sanpham)
                         ->with('success', 'Đánh giá đã được gửi và đang chờ quản trị viên duyệt.');
    }
}