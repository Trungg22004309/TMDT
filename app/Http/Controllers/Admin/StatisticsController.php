<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Category;

class StatisticsController extends Controller
{
    public function index()
    {
        // Doanh thu theo tháng
        $revenueByMonth = Order::selectRaw('MONTH(ngaydat) as month, SUM(tongtien) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Sản phẩm bán chạy (lọc bỏ sản phẩm null)
        $bestProducts = OrderDetail::selectRaw('product_id, SUM(soluong) as total')
            ->groupBy('product_id')
            ->orderByDesc('total')
            ->take(5)
            ->with('product')
            ->get()
            ->filter(fn($item) => $item->product !== null);

        // Danh mục bán chạy
        $bestCategories = OrderDetail::selectRaw('products.id_danhmuc, SUM(tbl_chitietdonhang.soluong) as total')
            ->join('tbl_sanpham as products','tbl_chitietdonhang.product_id','=','products.id_sanpham')
            ->groupBy('products.id_danhmuc')
            ->orderByDesc('total')
            ->take(5)
            ->get()
            ->map(function($item){
                $item->category = Category::find($item->id_danhmuc);
                return $item;
            });

        // Tồn kho
        $stock = Product::select('tensanpham','soluong')->get();

        return view('admin.statistics.index', compact('revenueByMonth','bestProducts','bestCategories','stock'));
    }
}
