<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('thongso');

        if ($request->filled('tukhoa')) {
            $query->where('tensanpham','like','%'.$request->tukhoa.'%');
        }
        if ($request->filled('danhmuc')) {
            $query->where('id_danhmuc',$request->danhmuc);
        }
        if ($request->filled('thuonghieu')) {
            $query->where('id_thuonghieu',$request->thuonghieu);
        }
        if ($request->filled('gioitinh')) {
            $query->whereHas('thongso', function($q) use ($request){
                $q->where('gioitinh',$request->gioitinh);
            });
        }
        if ($request->filled('mausac')) {
            $query->whereHas('thongso', function($q) use ($request){
                $q->where('mausac','like','%'.$request->mausac.'%');
            });
        }

        if ($request->sort=='asc') {
            $query->orderBy('giasanpham','asc');
        } elseif ($request->sort=='desc') {
            $query->orderBy('giasanpham','desc');
        } else {
            $query->orderBy('id_sanpham','desc');
        }

        $products = $query->paginate(16)->appends($request->all());
        $categories = Category::all();
        $brands = Brand::all();

        return view('search.index', compact('products','categories','brands'));
    }
}
