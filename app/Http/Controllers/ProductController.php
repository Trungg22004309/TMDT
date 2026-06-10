<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Review;

class ProductController extends Controller
{
    public function show($id)
    {
        $product = Product::with(['brand', 'images', 'thongso'])->findOrFail($id);

       // ==================== CODE GỢI Ý SẢN PHẨM (NÂNG CẤP) ====================
        
        // 1. Lưu Danh mục
        $recentCategories = session()->get('recent_categories', []);
        if (!in_array($product->id_danhmuc, $recentCategories)) {
            array_unshift($recentCategories, $product->id_danhmuc);
            session()->put('recent_categories', array_slice($recentCategories, 0, 3)); 
        }

        // 2. Lưu Thông số (Loại máy & Chất liệu dây) nếu sản phẩm có thông số
        if ($product->thongso) {
            // Lưu Loại máy (Bỏ qua N/A)
            $loaimay = $product->thongso->loaimay;
            if ($loaimay && $loaimay !== 'N/A') {
                $recentLoaiMay = session()->get('recent_loaimay', []);
                if (!in_array($loaimay, $recentLoaiMay)) {
                    array_unshift($recentLoaiMay, $loaimay);
                    session()->put('recent_loaimay', array_slice($recentLoaiMay, 0, 3));
                }
            }

            // Lưu Chất liệu dây (Bỏ qua N/A)
            $chatlieuday = $product->thongso->chatlieuday;
            if ($chatlieuday && $chatlieuday !== 'N/A') {
                $recentDay = session()->get('recent_chatlieuday', []);
                if (!in_array($chatlieuday, $recentDay)) {
                    array_unshift($recentDay, $chatlieuday);
                    session()->put('recent_chatlieuday', array_slice($recentDay, 0, 3));
                }
            }
        }
        // =========================================================================


        $related = Product::where('id_danhmuc', $product->id_danhmuc)
            ->where('id_sanpham', '!=', $id)
            ->limit(8)->get();

        $categories = Category::all();
        $brands = Brand::all();


        $reviews = Review::where('id_sanpham', $id)
            ->where('trangthai', 1)
            ->latest('ngaydanhgia', 'desc')
            ->get();

        return view('product.show', compact('product', 'related', 'categories', 'brands', 'reviews'));
    }
}
