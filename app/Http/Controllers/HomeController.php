<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class HomeController extends Controller
{
    public function index()
    {
        // Code lấy danh sách sản phẩm và danh mục cũ của bạn (Giữ nguyên)
        $products = Product::where('tinhtrang', 1)->paginate(16);
        $categories = Category::all(); 

        // ==================== THUẬT TOÁN GỢI Ý ĐA CHIỀU ====================
        $recentCategories = session()->get('recent_categories', []);
        $recentLoaiMay    = session()->get('recent_loaimay', []);
        $recentDay        = session()->get('recent_chatlieuday', []);

        // Kiểm tra xem khách có lịch sử xem gì chưa
        if (!empty($recentCategories) || !empty($recentLoaiMay) || !empty($recentDay)) {
            
            $recommendedProducts = Product::where('tinhtrang', 1)
                ->where(function($query) use ($recentCategories, $recentLoaiMay, $recentDay) {
                    
                    // 1. Khớp theo danh mục
                    if (!empty($recentCategories)) {
                        $query->orWhereIn('id_danhmuc', $recentCategories);
                    }

                    // 2. Hoặc khớp theo bảng thông số (Loại máy hoặc Chất liệu dây)
                    if (!empty($recentLoaiMay) || !empty($recentDay)) {
                        $query->orWhereHas('thongso', function($q) use ($recentLoaiMay, $recentDay) {
                            if (!empty($recentLoaiMay)) {
                                $q->whereIn('loaimay', $recentLoaiMay);
                            }
                            if (!empty($recentDay)) {
                                $q->orWhereIn('chatlieuday', $recentDay);
                            }
                        });
                    }
                })
                ->inRandomOrder() // Lấy ngẫu nhiên các sản phẩm thoả mãn điều kiện
                ->limit(8)        // Chỉ hiển thị 4 sản phẩm
                ->get();
                
        } else {
            // Trường hợp khách chưa xem gì: Gợi ý ngẫu nhiên 4 sản phẩm mới nhất
            $recommendedProducts = Product::where('tinhtrang', 1)
                ->latest('id_sanpham')
                ->limit(8)
                ->get();
        }
        // ===================================================================

        // Truyền thêm biến $recommendedProducts ra ngoài giao diện
        return view('home.index', compact('products', 'categories', 'recommendedProducts'));
    }
}