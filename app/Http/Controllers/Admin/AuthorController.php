<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AuthorController extends Controller
{
    // 📜 Danh sách tác giả
    public function index(Request $request)
    {
        $authors = Author::withCount('books')
            ->when($request->search, function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.authors.index', compact('authors'));
    }


    // ➕ Form thêm
    public function create()
    {
        return view('admin.authors.create');
    }

    // 💾 Lưu tác giả
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
        ]);

        $name = trim($request->name);
        $slug = Str::slug($name);

        // 🔒 Tránh trùng slug
        $count = Author::where('slug', 'like', "{$slug}%")->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        Author::create([
            'name'   => $name,
            'slug'   => $slug,              // ✅ BẮT BUỘC
            'bio'    => $request->bio,
            'status' => $request->status ?? 1,
        ]);

        return redirect()
            ->route('admin.authors.index')
            ->with('success', 'Đã thêm tác giả');
    }

    // ✏️ Form sửa
    public function edit(Author $author)
    {
        return view('admin.authors.edit', compact('author'));
    }

    // 🔁 Cập nhật
    public function update(Request $request, Author $author)
    {
        $request->validate([
            'name' => 'required|max:255',
        ]);

        $name = trim($request->name);

        // Chỉ tạo slug mới nếu đổi tên
        if ($name !== $author->name) {
            $slug = Str::slug($name);

            $count = Author::where('slug', 'like', "{$slug}%")
                ->where('id', '!=', $author->id)
                ->count();

            if ($count > 0) {
                $slug .= '-' . ($count + 1);
            }

            $author->slug = $slug;
        }

        $author->update([
            'name'   => $name,
            'bio'    => $request->bio,
            'status' => $request->status ?? 1,
        ]);

        return redirect()
            ->route('admin.authors.index')
            ->with('success', 'Cập nhật thành công');
    }

    // ❌ Xóa
    public function destroy(Author $author)
    {
        if ($author->books()->exists()) {
            return back()->with('error', 'Không thể xóa tác giả đang có sách');
        }

        $author->delete();

        return back()->with('success', 'Đã xóa tác giả');
    }

}
