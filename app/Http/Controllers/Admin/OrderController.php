<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 📋 DANH SÁCH ĐƠN HÀNG
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $query = Order::query();

        // 🔍 Tìm theo tên / SĐT
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        // 🔎 Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    /*
    |--------------------------------------------------------------------------
    | ➕ FORM TẠO ĐƠN (ADMIN TẠO THỦ CÔNG)
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $books = Book::where('stock', '>', 0)
            ->orderBy('title')
            ->get();

        return view('admin.orders.create', compact('books'));
    }

    /*
    |--------------------------------------------------------------------------
    | 💾 LƯU ĐƠN + CHI TIẾT
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name'    => 'required|max:255',
            'customer_phone'   => 'required|max:20',
            'customer_address' => 'nullable|max:255',

            'book_id'          => 'required|array|min:1',
            'book_id.*'        => 'exists:books,id',
            'quantity'         => 'required|array',
            'quantity.*'       => 'integer|min:1',
        ]);

        DB::transaction(function () use ($request) {

            // 1️⃣ Tạo đơn hàng
            $order = Order::create([
                'customer_name'    => $request->customer_name,
                'customer_phone'   => $request->customer_phone,
                'customer_address' => $request->customer_address,
                'status'           => 'pending',
                'total_amount'     => 0,
            ]);

            $total = 0;

            // 2️⃣ Tạo chi tiết đơn
            foreach ($request->book_id as $i => $bookId) {

                $book = Book::lockForUpdate()->findOrFail($bookId);
                $qty  = $request->quantity[$i];

                if ($book->stock < $qty) {
                    throw new \Exception("Sách '{$book->title}' không đủ tồn kho");
                }

                $subtotal = $book->price * $qty;
                $total   += $subtotal;

                OrderItem::create([
                    'order_id'     => $order->id,
                    'book_id'      => $book->id,
                    'product_name' => $book->title,
                    'price'        => $book->price,
                    'quantity'     => $qty,
                    'subtotal'     => $subtotal,
                ]);
            }

            // 3️⃣ Cập nhật tổng tiền
            $order->update([
                'total_amount' => $total,
            ]);
        });

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Tạo đơn hàng thành công');
    }

    /*
    |--------------------------------------------------------------------------
    | 👁️ CHI TIẾT ĐƠN HÀNG
    |--------------------------------------------------------------------------
    */
    public function show(Order $order)
    {
        $order->load('items.book');
        return view('admin.orders.show', compact('order'));
    }

    /*
    |--------------------------------------------------------------------------
    | ✏️ SỬA ĐƠN (CHỈ SỬA THÔNG TIN KHÁCH)
    |--------------------------------------------------------------------------
    */
    public function edit(Order $order)
    {
        if (in_array($order->status, ['completed', 'cancelled'])) {
            return redirect()
                ->route('admin.orders.show', $order)
                ->with('error', 'Không thể sửa đơn đã hoàn thành hoặc đã hủy.');
        }

        return view('admin.orders.edit', compact('order'));
    }

    /*
    |--------------------------------------------------------------------------
    | 💾 CẬP NHẬT ĐƠN
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, Order $order)
    {
        // ⛔ Không cho sửa nếu đã hủy
        if ($order->status === 'cancelled') {
            return back()->with('error', 'Đơn hàng đã bị hủy, không thể chỉnh sửa');
        }

        $request->validate([
            'customer_name'    => 'required|max:255',
            'customer_phone'   => 'required|max:20',
            'customer_address' => 'nullable|max:255',
            'status'           => 'required|in:pending,processing,shipping,completed,cancelled',
        ]);

        DB::transaction(function () use ($order, $request) {

            // ✅ Nếu chuyển sang HOÀN THÀNH → trừ kho (1 lần duy nhất)
            if (
                $request->status === 'completed' &&
                $order->status !== 'completed'
            ) {
                foreach ($order->items as $item) {
                    $item->book->decrement('stock', $item->quantity);
                }
            }

            $order->update([
                'customer_name'    => $request->customer_name,
                'customer_phone'   => $request->customer_phone,
                'customer_address' => $request->customer_address,
                'status'           => $request->status,
            ]);
        });

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Cập nhật đơn hàng thành công');
    }


    /*
    |--------------------------------------------------------------------------
    | 🔁 ĐỔI TRẠNG THÁI ĐƠN
    |--------------------------------------------------------------------------
    */
    public function updateStatus(Request $request, Order $order)
    {
        if ($order->status === 'cancelled') {
            return back()->with('error', 'Đơn hàng đã bị hủy.');
        }

        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        DB::transaction(function () use ($order, $request) {

            // ❗ Chỉ trừ kho khi CHUYỂN sang completed
            if ($request->status === 'completed' && $order->status !== 'completed') {
                foreach ($order->items as $item) {
                    $item->book->decrement('stock', $item->quantity);
                }
            }

            $order->update([
                'status' => $request->status,
            ]);
        });

        return back()->with('success', 'Cập nhật trạng thái thành công');
    }

    /*
    |--------------------------------------------------------------------------
    | ❌ KHÔNG CHO XÓA ĐƠN
    |--------------------------------------------------------------------------
    */
    public function destroy(Order $order)
    {
        return back()->with('error', 'Không cho phép xóa đơn hàng.');
    }
}
