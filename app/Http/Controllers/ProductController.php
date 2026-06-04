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
        $product = Product::with(['brand','images','thongso'])->findOrFail($id);

        $related = Product::where('id_danhmuc',$product->id_danhmuc)
                          ->where('id_sanpham','!=',$id)
                          ->limit(4)->get();

        $categories = Category::all();
        $brands = Brand::all();

        $reviews = Review::with('user')
                         ->where('id_sanpham',$id)
                         ->orderBy('ngaydanhgia','desc')
                         ->get();

        return view('product.show', compact('product','related','categories','brands','reviews'));
    }
}
