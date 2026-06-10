<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Danh sách danh mục
    public function index()
    {
        $categories = Category::all(); // lấy tất cả
        return view('admin.danhmuc.index', compact('categories'));
    }

    // Form thêm mới
    public function create()
    {
        return view('admin.danhmuc.create');
    }

    // Lưu thêm mới
    public function store(Request $request)
    {
        $request->validate([
            'tendanhmuc' => 'required|unique:tbl_danhmuc',
        ]);

        Category::create($request->only(['tendanhmuc','hadanhmuc','tinhtrang2']));

        return redirect()->route('admin.category.index')->with('success','Thêm danh mục thành công');
    }

    // Form sửa
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.danhmuc.edit', compact('category'));
    }

    // Cập nhật
    public function update(Request $request, $id)
    {
    $request->validate([
        'tendanhmuc' => 'required|string|max:255',
    ]);

    $category = Category::findOrFail($id);
    $category->update($request->only(['tendanhmuc','hadanhmuc','tinhtrang2']));

    return redirect()->route('category.index')->with('success','Cập nhật danh mục thành công');
    }   


    // Xóa
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
    
        return redirect()->route('admin.category.index')->with('success','Xóa danh mục thành công');
    }
}
