@extends('layouts.app')

@section('title', 'Chi tiết đơn hàng')

@section('content')
    <div class="container">
        <h2 class="mb-4">Chi tiết đơn hàng #{{ $order->id }}</h2>

        <!-- NÚT SỬA ĐƠN HÀNG -->
        <a href="{{ route('admin.orders.edit', $order->id) }}" class="btn btn-warning mb-3">
            <i class="bi bi-pencil-square"></i> Sửa đơn hàng
        </a>

        <div class="card mb-4 p-3">
            <h5>Thông tin khách hàng</h5>
            <p><strong>Họ tên:</strong> {{ $order->customer_name }}</p>
            <p><strong>Số điện thoại:</strong> {{ $order->customer_phone }}</p>
            <p><strong>Địa chỉ:</strong> {{ $order->customer_address }}</p>
            <p><strong>Trạng thái:</strong> {{ $order->status }}</p>
        </div>

        <div class="card p-3">
            <h5>Sản phẩm trong đơn</h5>

            <table class="table table-bordered mt-3">
                <thead>
                <tr>
                    <th>Sách</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Tạm tính</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>{{ number_format($item->price) }} đ</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->subtotal) }} đ</td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <h4 class="text-end mt-3">
                <strong>Tổng tiền:</strong> {{ number_format($order->total_amount) }} đ
            </h4>
        </div>
    </div>
@endsection
