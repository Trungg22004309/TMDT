<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    public function show($id)
    {
        $category = Category::findOrFail($id);
    
        if ($id == 8) {
            $products = Product::whereHas('thongso', function($q){
                $q->where('gioitinh','Nữ');
            })->paginate(16);
        } elseif ($id == 11) {
            $products = Product::whereHas('thongso', function($q){
                $q->where('gioitinh','Nam');
            })->paginate(16);
        } else {
            $products = Product::where('id_danhmuc',$id)
                               ->where('tinhtrang',1)
                               ->paginate(16);
        }
    
        $categories = Category::all(); // thêm dòng này để menu không lỗi
    
        return view('category.show', compact('category','products','categories'));
    }
    
    
    
}
