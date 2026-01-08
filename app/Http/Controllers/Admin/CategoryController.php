<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // 📋 Danh sách + tìm kiếm + đếm số sách
    public function index(Request $request)
    {
        $categories = Category::withCount('books')
            ->when($request->search, function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    // ➕ Form thêm
    public function create()
    {
        return view('admin.categories.create');
    }

    // 💾 Lưu mới
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Category::create($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Thêm thể loại thành công!');
    }

    // ✏️ Form sửa
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    // 🔁 Cập nhật
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Cập nhật thành công!');
    }

    // ❌ Xóa (chỉ khi không có sách)
    public function destroy(Category $category)
    {
        if ($category->books()->exists()) {
            return back()->with('error', 'Không thể xóa thể loại đang có sách');
        }

        $category->delete();

        return back()->with('success', 'Đã xóa thể loại');
    }
}
