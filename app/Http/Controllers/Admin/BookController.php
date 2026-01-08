<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookController extends Controller
{
    // 📜 Danh sách sách
    public function index(Request $request)
    {
        $query = Book::with(['category', 'author']);

        // 🔍 Tìm kiếm theo tên sách hoặc tác giả
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('author', function ($a) use ($search) {
                        $a->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // 📂 Lọc theo danh mục
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $books = $query->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.books.index', compact('books', 'categories'));
    }

    // ➕ Form thêm sách
    public function create()
    {
        $authors = Author::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.books.create', compact('authors', 'categories'));
    }

    // 💾 Lưu sách mới
    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'author_id'    => 'nullable|exists:authors,id',
            'author_name'  => 'nullable|string|max:255',
            'price'        => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'category_id'  => 'required|exists:categories,id',
            'image'        => 'nullable|image|max:2048',
        ]);

        // ❗ Bắt buộc phải có tác giả
        if (!$request->author_id && !$request->author_name) {
            return back()
                ->withErrors(['author' => 'Vui lòng chọn hoặc nhập tác giả'])
                ->withInput();
        }

        // 🎯 XỬ LÝ TÁC GIẢ (FIX SLUG)
        if ($request->author_id) {
            $authorId = $request->author_id;
        } else {
            $name = trim($request->author_name);
            $slug = Str::slug($name);

            $author = Author::firstOrCreate(
                ['slug' => $slug],          // tránh trùng
                ['name' => $name]
            );

            $authorId = $author->id;
        }

        // 📦 Dữ liệu sách
        $data = $request->only([
            'title', 'price', 'stock', 'category_id'
        ]);
        $data['author_id'] = $authorId;

        // 📷 Upload ảnh
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/books'), $imageName);
            $data['image'] = $imageName;
        }

        Book::create($data);

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Thêm sách thành công!');
    }

    // ✏️ Form sửa
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $authors = Author::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.books.edit', compact('book', 'authors', 'categories'));
    }

    // 🔁 Cập nhật sách
    public function update(Request $request, $id)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'author_id'    => 'nullable|exists:authors,id',
            'author_name'  => 'nullable|string|max:255',
            'price'        => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'category_id'  => 'required|exists:categories,id',
            'image'        => 'nullable|image|max:2048',
        ]);

        if (!$request->author_id && !$request->author_name) {
            return back()
                ->withErrors(['author' => 'Vui lòng chọn hoặc nhập tác giả'])
                ->withInput();
        }

        $book = Book::findOrFail($id);

        // 🎯 XỬ LÝ TÁC GIẢ (FIX SLUG)
        if ($request->author_id) {
            $authorId = $request->author_id;
        } else {
            $name = trim($request->author_name);
            $slug = Str::slug($name);

            $author = Author::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );

            $authorId = $author->id;
        }

        $data = $request->only([
            'title', 'price', 'stock', 'category_id'
        ]);
        $data['author_id'] = $authorId;

        // 📷 Ảnh
        if ($request->hasFile('image')) {
            if ($book->image && file_exists(public_path('images/books/' . $book->image))) {
                unlink(public_path('images/books/' . $book->image));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/books'), $imageName);
            $data['image'] = $imageName;
        }

        $book->update($data);

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Cập nhật sách thành công!');
    }

    // ❌ Xóa sách
    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        if ($book->image && file_exists(public_path('images/books/' . $book->image))) {
            unlink(public_path('images/books/' . $book->image));
        }

        $book->delete();

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Xóa sách thành công!');
    }
}
