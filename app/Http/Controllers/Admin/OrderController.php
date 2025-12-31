<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Book;
use Illuminate\Http\Request;
use App\Models\Inventory;
use App\Models\InventoryLog;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    // =============== CREATE FORM ===============
    public function create()
    {
        $books = Book::all();
        return view('admin.orders.create', compact('books'));
    }

    // =============== STORE ===============
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:50',
            'customer_address' => 'nullable|string|max:255',
            'status' => 'required',
            'book_id.*' => 'required|exists:books,id',
            'quantity.*' => 'required|integer|min:1',
        ]);

        // Tính tổng tiền
        $total = 0;
        foreach ($request->book_id as $i => $bookId) {
            $book = Book::find($bookId);
            $total += $book->price * $request->quantity[$i];
        }

        // Tạo đơn hàng
        $order = Order::create([
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'total_amount' => $total,
            'status' => $request->status,
        ]);

        // Lưu item
        foreach ($request->book_id as $i => $bookId) {
            $book = Book::find($bookId);

            OrderItem::create([
                'order_id' => $order->id,
                'book_id' => $bookId,
                'product_name' => $book->title,
                'quantity' => $request->quantity[$i],
                'price' => $book->price,
                'subtotal' => $book->price * $request->quantity[$i],
            ]);
        }

        return redirect()->route('admin.orders.index')
            ->with('success', 'Tạo đơn hàng thành công!');
    }

    // =============== SHOW ===============
    public function show(Order $order)
    {
        $order->load('items.book');
        return view('admin.orders.show', compact('order'));
    }

    // =============== EDIT FORM ===============
    public function edit(Order $order)
    {
        $order->load('items.book');
        $books = Book::all();
        return view('admin.orders.edit', compact('order', 'books'));
    }

    // =============== UPDATE ===============
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'customer_name' => 'required',
            'customer_phone' => 'required',
            'status' => 'required',
            'quantity.*' => 'required|integer|min:1'
        ]);

        // Cập nhật thông tin đơn hàng
        $order->update([
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'status' => $request->status,
        ]);

        // Tính lại tổng
        $total = 0;

        foreach ($order->items as $item) {
            $qty = $request->quantity[$item->id];   // quantity[item_id]

            $item->update([
                'quantity' => $qty,
                'subtotal' => $qty * $item->price,
            ]);

            $total += $qty * $item->price;
        }

        $order->update([
            'total_amount' => $total
        ]);

        return redirect()
            ->route('admin.orders.show', $order->id)
            ->with('success', 'Cập nhật đơn hàng thành công!');
    }

    // =============== DELETE ===============
    public function destroy(Order $order)
    {
        $order->items()->delete();
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Xóa đơn hàng thành công!');
    }
}
