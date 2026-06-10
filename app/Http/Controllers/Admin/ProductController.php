<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ThongSo;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    // Danh sách sản phẩm
    public function index()
    {
        $products = Product::with([
            'category',
            'brand',
            'thongso',
            'images'
        ])->get();

        return view('admin.sanpham.index', compact('products'));
    }

    // Form thêm sản phẩm
    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();

        return view('admin.sanpham.create', compact(
            'categories',
            'brands'
        ));
    }

    // Lưu sản phẩm
    public function store(Request $request)
    {
        $request->validate([
            'masanpham' => 'required|unique:tbl_sanpham,masanpham',
            'tensanpham' => 'required',
            'giasanpham' => 'required|numeric',
            'soluong' => 'required|integer',
            'id_danhmuc' => 'required',
            'id_thuonghieu' => 'required',
            'hinhanh' => 'nullable|image'
        ]);

        $filename = null;

        // Upload ảnh đại diện
        if ($request->hasFile('hinhanh')) {

            $file = $request->file('hinhanh');

            $filename =
                time().'_'.$file->getClientOriginalName();

            $file->move(
                public_path('uploadssp'),
                $filename
            );
        }

        // Thêm sản phẩm
        $product = Product::create([
            'masanpham' => $request->masanpham,
            'tensanpham' => $request->tensanpham,
            'giasanpham' => $request->giasanpham,
            'soluong' => $request->soluong,
            'hinhanh' => $filename,
            'tinhtrang' => $request->tinhtrang,
            'id_danhmuc' => $request->id_danhmuc,
            'id_thuonghieu' => $request->id_thuonghieu,
        ]);

        // Thông số kỹ thuật
        ThongSo::create([
            'id_sanpham' => $product->id_sanpham,
            'gioitinh' => $request->gioitinh,
            'duongkinh' => $request->duongkinh,
            'phongcach' => $request->phongcach,
            'tinhnang' => $request->tinhnang,
            'loaimay' => $request->loaimay,
            'mausac' => $request->mausac,
            'chatlieuday' => $request->chatlieuday,
            'dochiunuoc' => $request->dochiunuoc,
        ]);

        // Ảnh mô tả
        if ($request->hasFile('hinhanhmota')) {

            foreach ($request->file('hinhanhmota') as $image) {

                $newName =
                    time().'_'.$image->getClientOriginalName();

                $image->move(
                    public_path('uploadssp'),
                    $newName
                );

                ProductImage::create([
                    'id_sanpham' => $product->id_sanpham,
                    'hinhanhmota' => $newName
                ]);
            }
        }

        return redirect()
            ->route('admin.product.index')
            ->with(
                'success',
                'Thêm sản phẩm thành công'
            );
    }

    // Form sửa
    public function edit($id)
    {
        $product = Product::with([
            'category',
            'brand',
            'thongso',
            'images'
        ])->findOrFail($id);

        $categories = Category::all();
        $brands = Brand::all();

        return view(
            'admin.sanpham.edit',
            compact(
                'product',
                'categories',
                'brands'
            )
        );
    }

    // Cập nhật sản phẩm
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'masanpham' => 'required',
            'tensanpham' => 'required',
            'giasanpham' => 'required|numeric',
            'soluong' => 'required|integer',
            'id_danhmuc' => 'required',
            'id_thuonghieu' => 'required',
        ]);

        $filename = $product->hinhanh;

        // Upload ảnh mới
        if ($request->hasFile('hinhanh')) {

            if (
                $product->hinhanh &&
                File::exists(
                    public_path(
                        'uploadssp/' .
                        $product->hinhanh
                    )
                )
            ) {
                File::delete(
                    public_path(
                        'uploadssp/' .
                        $product->hinhanh
                    )
                );
            }

            $file = $request->file('hinhanh');

            $filename =
                time().'_'.$file->getClientOriginalName();

            $file->move(
                public_path('uploadssp'),
                $filename
            );
        }

        // Cập nhật sản phẩm
        $product->update([
            'masanpham' => $request->masanpham,
            'tensanpham' => $request->tensanpham,
            'giasanpham' => $request->giasanpham,
            'soluong' => $request->soluong,
            'hinhanh' => $filename,
            'tinhtrang' => $request->tinhtrang,
            'id_danhmuc' => $request->id_danhmuc,
            'id_thuonghieu' => $request->id_thuonghieu,
        ]);

        // Cập nhật thông số
        if ($product->thongso) {

            $product->thongso()->update([
                'gioitinh' => $request->gioitinh,
                'duongkinh' => $request->duongkinh,
                'phongcach' => $request->phongcach,
                'tinhnang' => $request->tinhnang,
                'loaimay' => $request->loaimay,
                'mausac' => $request->mausac,
                'chatlieuday' => $request->chatlieuday,
                'dochiunuoc' => $request->dochiunuoc,
            ]);
        }

        return redirect()
            ->route('admin.product.index')
            ->with(
                'success',
                'Cập nhật sản phẩm thành công'
            );
    }

    // Xóa sản phẩm
    public function destroy($id)
    {
        $product = Product::with([
            'images',
            'thongso'
        ])->findOrFail($id);

        // Xóa ảnh đại diện
        if (
            $product->hinhanh &&
            File::exists(
                public_path(
                    'uploadssp/' .
                    $product->hinhanh
                )
            )
        ) {
            File::delete(
                public_path(
                    'uploadssp/' .
                    $product->hinhanh
                )
            );
        }

        // Xóa ảnh mô tả
        foreach ($product->images as $image) {

            if (
                File::exists(
                    public_path(
                        'uploadssp/' .
                        $image->hinhanhmota
                    )
                )
            ) {
                File::delete(
                    public_path(
                        'uploadssp/' .
                        $image->hinhanhmota
                    )
                );
            }
        }

        ProductImage::where(
            'id_sanpham',
            $id
        )->delete();

        ThongSo::where(
            'id_sanpham',
            $id
        )->delete();

        $product->delete();

        return redirect()
            ->route('admin.product.index')
            ->with(
                'success',
                'Xóa sản phẩm thành công'
            );
    }
}