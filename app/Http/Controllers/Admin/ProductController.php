<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Danh sách sản phẩm
    public function index()
    {
        $products = Product::with(['category','brand'])->get();
        return view('admin.sanpham.index', compact('products'));
    }

    // Form thêm mới
    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        return view('admin.sanpham.create', compact('categories','brands'));
    }

    // Lưu thêm mới
    public function store(Request $request)
    {
        $request->validate([
            'tensanpham' => 'required|unique:tbl_sanpham',
            'id_danhmuc' => 'required',
            'id_thuonghieu' => 'required',
        ]);

        Product::create($request->only([
            'tensanpham','id_danhmuc','id_thuonghieu','gia','mota'
        ]));

        return redirect()->route('product.index')->with('success','Thêm sản phẩm thành công');
    }

    // Form sửa
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        $brands = Brand::all();
        return view('admin.sanpham.edit', compact('product','categories','brands'));
    }

    // Cập nhật
    public function update(Request $request, $id)
    {
        $request->validate([
            'tensanpham' => 'required',
            'id_danhmuc' => 'required',
            'id_thuonghieu' => 'required',
        ]);

        $product = Product::findOrFail($id);
        $product->update($request->only([
            'tensanpham','id_danhmuc','id_thuonghieu','gia','mota'
        ]));

        return redirect()->route('product.index')->with('success','Cập nhật sản phẩm thành công');
    }

    // Xóa
    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect()->route('product.index')->with('success','Xóa sản phẩm thành công');
    }
}
