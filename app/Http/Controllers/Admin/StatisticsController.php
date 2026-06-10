<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{
    /**
     * THỐNG KÊ DOANH THU THEO KHÁCH HÀNG
     */
  public function customerRevenue(Request $request)
{
    $year = $request->get('year');

    $customers = DB::table('tbl_dangky')
        ->join('tbl_donhang', 'tbl_dangky.user_id', '=', 'tbl_donhang.user_id')
        ->select(
            'tbl_dangky.user_id',
            'tbl_dangky.tenkhachhang',
            'tbl_dangky.email',
            DB::raw('COUNT(tbl_donhang.id) as so_don'),
            DB::raw('SUM(tbl_donhang.tongtien) as tong_doanh_thu')
        )
        ->where('tbl_donhang.trangthai', 4)

        ->when($year, function ($query) use ($year) {
            $query->whereYear('tbl_donhang.ngaydat', $year);
        })

        ->groupBy(
            'tbl_dangky.user_id',
            'tbl_dangky.tenkhachhang',
            'tbl_dangky.email'
        )

        ->orderByDesc('tong_doanh_thu')

        ->paginate(10);


    return view(
        'admin.statistics.customer_revenue',
        compact('customers', 'year')
    );
}

    /**
     * THỐNG KÊ THEO MẶT HÀNG
     */
    public function productRevenue(Request $request)
    {
        $year = $request->year;

        $query = DB::table('tbl_chitietdonhang')
            ->join(
                'tbl_sanpham',
                'tbl_sanpham.id_sanpham',
                '=',
                'tbl_chitietdonhang.product_id'
            )
            ->join(
                'tbl_donhang',
                'tbl_donhang.id',
                '=',
                'tbl_chitietdonhang.donhang_id'
            )
            ->select(
                'tbl_sanpham.id_sanpham',
                'tbl_sanpham.tensanpham',
                DB::raw('SUM(tbl_chitietdonhang.soluong) as tong_ban'),
                DB::raw('SUM(tbl_chitietdonhang.soluong * tbl_chitietdonhang.giaban) as doanh_thu')
            )
            ->where('tbl_donhang.trangthai', 4);

        if ($year) {
            $query->whereYear('tbl_donhang.ngaydat', $year);
        }

        $products = $query
            ->groupBy(
                'tbl_sanpham.id_sanpham',
                'tbl_sanpham.tensanpham'
            )
            ->orderByDesc('doanh_thu')
            ->paginate(10);

        return view(
            'admin.statistics.product_revenue',
            compact('products', 'year')
        );
    }

    /**
     * THỐNG KÊ DOANH THU THEO THÁNG
     */
    public function revenueByMonth(Request $request)
    {
        $year = $request->year ?? date('Y');

        $revenues = DB::table('tbl_donhang')
            ->select(
                DB::raw('MONTH(ngaydat) as thang'),
                DB::raw('SUM(tongtien) as doanh_thu')
            )
            ->where('trangthai', 4)
            ->whereYear('ngaydat', $year)
            ->groupBy(DB::raw('MONTH(ngaydat)'))
            ->orderBy('thang')
            ->get();

        return view(
            'admin.statistics.revenue_month',
            compact('revenues', 'year')
        );
    }

    /**
     * THỐNG KÊ DOANH THU THEO QUÝ
     */
    public function revenueByQuarter(Request $request)
    {
        $year = $request->year ?? date('Y');

        $revenues = DB::table('tbl_donhang')
            ->select(
                DB::raw('QUARTER(ngaydat) as quy'),
                DB::raw('SUM(tongtien) as doanh_thu')
            )
            ->where('trangthai', 4)
            ->whereYear('ngaydat', $year)
            ->groupBy(DB::raw('QUARTER(ngaydat)'))
            ->orderBy('quy')
            ->get();

        return view(
            'admin.statistics.revenue_quarter',
            compact('revenues', 'year')
        );
    }

    /**
     * THỐNG KÊ DOANH THU THEO NĂM
     */
    public function revenueByYear()
    {
        $revenues = DB::table('tbl_donhang')
            ->select(
                DB::raw('YEAR(ngaydat) as nam'),
                DB::raw('SUM(tongtien) as doanh_thu')
            )
            ->where('trangthai', 4)
            ->groupBy(DB::raw('YEAR(ngaydat)'))
            ->orderBy('nam')
            ->get();

        return view(
            'admin.statistics.revenue_year',
            compact('revenues')
        );
    }
}