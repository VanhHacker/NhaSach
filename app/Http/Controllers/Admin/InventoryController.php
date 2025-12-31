<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Book;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    // Danh sách kho
    public function index()
    {
        $inventories = Inventory::with('category', 'admin')
            ->latest()
            ->paginate(10);

        return view('admin.inventories.index', compact('inventories'));
    }

    // Form thêm kho
    public function create()
    {
        $categories = Category::all();
        return view('admin.inventories.create', compact('categories'));
    }

    // Lưu kho mới
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'category_id' => 'required|exists:categories,id',
            'import_price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
        ]);

        Inventory::create([
            'title' => $request->title,
            'author' => $request->author,
            'category_id' => $request->category_id,
            'import_price' => $request->import_price,
            'quantity' => $request->quantity,
            'status' => 'draft',
            'note' => $request->note,
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('admin.inventories.index')
            ->with('success', 'Thêm sách vào kho thành công!');
    }

    // Form sửa kho
    public function edit(Inventory $inventory)
    {
        $categories = Category::all();
        return view('admin.inventories.edit', compact('inventory', 'categories'));
    }

    // Cập nhật kho
    public function update(Request $request, Inventory $inventory)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'category_id' => 'required|exists:categories,id',
            'import_price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'status' => 'required',
        ]);

        $inventory->update($request->all());

        return redirect()
            ->route('admin.inventories.index')
            ->with('success', 'Cập nhật kho thành công!');
    }

    // Xóa kho
    public function destroy(Inventory $inventory)
    {
        $inventory->delete();

        return redirect()
            ->route('admin.inventories.index')
            ->with('success', 'Xóa sách trong kho thành công!');
    }
    public function publish(Inventory $inventory)
    {
        // Chỉ cho phép khi đã approved
        if ($inventory->status !== 'approved') {
            return back()->with('error', 'Kho chưa được duyệt!');
        }

        DB::transaction(function () use ($inventory) {

            // 1️⃣ Tạo sách trong bảng books
            Book::create([
                'title'       => $inventory->title,
                'author'      => $inventory->author,
                'category_id' => $inventory->category_id,
                'price'       => $inventory->import_price * 1.3, // ví dụ markup 30%
                'stock'       => $inventory->quantity,
                'status'      => 'active',
            ]);

            // 2️⃣ Đánh dấu kho đã chuyển
            $inventory->update([
                'status' => 'published'
            ]);
        });

        return redirect()
            ->route('admin.inventories.index')
            ->with('success', 'Đã đưa sách vào mục bán!');
    }

}
