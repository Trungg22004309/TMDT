<?php 
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\User;
use Carbon\Carbon;
use DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard.index');
    }

    // API Ajax cho biểu đồ
    public function getData(Request $request)
    {
        $filter = $request->get('filter','30days');
        $start = match($filter) {
            '7days' => Carbon::now()->subDays(7),
            '30days' => Carbon::now()->subDays(30),
            'month' => Carbon::now()->startOfMonth(),
            'year' => Carbon::now()->startOfYear(),
            default => Carbon::now()->subDays(30),
        };

        // Doanh thu theo thời gian
        $revenue = Order::where('ngaydat','>=',$start)
            ->select(DB::raw('DATE(ngaydat) as date'), DB::raw('SUM(tongtien) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Đơn hàng theo thời gian
        $orders = Order::where('ngaydat','>=',$start)
            ->select(DB::raw('DATE(ngaydat) as date'), DB::raw('COUNT(*) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Doanh thu theo thương hiệu
        $brandRevenue = OrderDetail::join('tbl_sanpham','tbl_chitietdonhang.product_id','=','tbl_sanpham.id_sanpham')
            ->join('tbl_thuonghieu','tbl_sanpham.id_thuonghieu','=','tbl_thuonghieu.id_thuonghieu')
            ->select('tbl_thuonghieu.tenthuonghieu', DB::raw('SUM(tbl_chitietdonhang.soluong * tbl_chitietdonhang.giaban) as total'))
            ->groupBy('tbl_thuonghieu.tenthuonghieu')
            ->get();

        // Top 5 sản phẩm bán chạy
        $topProducts = OrderDetail::join('tbl_sanpham','tbl_chitietdonhang.product_id','=','tbl_sanpham.id_sanpham')
            ->select('tbl_sanpham.tensanpham', DB::raw('SUM(tbl_chitietdonhang.soluong) as total'))
            ->groupBy('tbl_sanpham.tensanpham')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        // KPI
        $kpi = [
            'totalRevenue' => Order::sum('tongtien'),
            'totalOrders' => Order::count(),
            'totalCustomers' => User::count(),
            'totalProducts' => Product::count(),
        ];

        // 10 đơn hàng mới nhất
        $latestOrders = Order::orderByDesc('ngaydat')->take(10)->get();

        return response()->json(compact('revenue','orders','brandRevenue','topProducts','kpi','latestOrders'));
    }
}
