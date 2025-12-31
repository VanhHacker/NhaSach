<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // 📜 Danh sách sách

    public function index(Request $request)
    {
        $query = Book::with('category');

        // 🔍 Tìm kiếm theo tên hoặc tác giả
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                    ->orWhere('author', 'like', "%$search%");
            });
        }

        // 📂 Lọc theo danh mục
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // ⚙️ Lấy danh sách và danh mục
        $books = $query->get();
        $categories = Category::all();

        return view('admin.books.index', compact('books', 'categories'))
            ->with([
                'search' => $request->search,
                'selectedCategory' => $request->category_id
            ]);
    }



    // ➕ Hiển thị form thêm sách
    public function create()
    {
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }

    // 💾 Lưu sách mới
    public function store(Request $request)
    {
        //$name= $request->image;
        //$price= $request->price;
        //$quantity= $request->stock;
        //$category_id= $request->category_id;
        //$description= $request->description;
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048', // ảnh là tùy chọn
        ]);

        $data = $request->except('image');

        // Xử lý upload ảnh nếu có
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/books'), $imageName);
            $data['image'] = $imageName;
        }

        Book::create($data);

        return redirect()->route('admin.books.index')->with('success', 'Thêm sách thành công!');
    }

    // ✏️ Hiển thị form sửa
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::all();
        return view('admin.books.edit', compact('book', 'categories'));
    }
    // 📖 Hiển thị chi tiết 1 sách
    public function show($id)
    {
        $book = Book::with('category')->findOrFail($id);
        return view('admin.books.show', compact('book'));
    }


    // 🔁 Cập nhật sách
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
        ]);

        $book = Book::findOrFail($id);
        $data = $request->except('image');

        // Nếu có ảnh mới thì xóa ảnh cũ và cập nhật ảnh mới
        if ($request->hasFile('image')) {
            if ($book->image && file_exists(public_path('images/books/' . $book->image))) {
                unlink(public_path('images/books/' . $book->image));
            }
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/books'), $imageName);
            $data['image'] = $imageName;
        }

        $book->update($data);

        return redirect()->route('admin.books.index')->with('success', 'Cập nhật sách thành công!');
    }

    // ❌ Xóa sách
    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        // Xóa ảnh khỏi thư mục nếu có
        if ($book->image && file_exists(public_path('images/books/' . $book->image))) {
            unlink(public_path('images/books/' . $book->image));
        }

        $book->delete();
        return redirect()->route('admin.books.index')->with('success', 'Xóa sách thành công!');
    }

}
