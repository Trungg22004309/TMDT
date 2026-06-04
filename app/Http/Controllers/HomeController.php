<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::where('tinhtrang',1)->paginate(16);
        $categories = Category::all(); // hoặc limit số lượng
        return view('home.index', compact('products','categories'));
    }
    
}
