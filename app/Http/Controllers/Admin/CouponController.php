<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::orderBy('id_magiamgia','desc')->get();

        return view('admin.coupon.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupon.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'magiamgia' => 'required|unique:tbl_magiamgia,magiamgia',
            'loaigiam' => 'required|in:phan_tram,tien_mat',
            'mucgiam' => 'required|numeric',
            'soluong' => 'required|integer',
            'ngayhethan' => 'required|date'
        ]);

        Coupon::create($request->all());

        return redirect()
            ->route('admin.coupon.index')
            ->with('success','Thêm mã giảm giá thành công');
    }

    public function edit($id)
    {
        $coupon = Coupon::findOrFail($id);

        return view('admin.coupon.edit', compact('coupon'));
    }

    public function update(Request $request,$id)
    {
        $coupon = Coupon::findOrFail($id);

        $coupon->update($request->all());

        return redirect()
            ->route('admin.coupon.index')
            ->with('success','Cập nhật thành công');
    }

    public function destroy($id)
    {
        Coupon::findOrFail($id)->delete();

        return back()->with('success','Xóa thành công');
    }
    public function toggleStatus($id)
{
    $coupon = Coupon::findOrFail($id);

    $coupon->tinhtrang = !$coupon->tinhtrang;
    $coupon->save();

    return back()->with('success','Cập nhật trạng thái thành công');
}
}