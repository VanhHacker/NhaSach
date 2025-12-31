@extends('layouts.app')

@section('title', 'Sửa đơn hàng')

@section('content')
    <div class="container">
        <h2 class="mb-4">Sửa đơn hàng #{{ $order->id }}</h2>

        <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
        @csrf
            @method('PUT')

            <!-- THÔNG TIN KHÁCH HÀNG -->
            <div class="card p-4 mb-4">
                <h5 class="mb-3">Thông tin khách hàng</h5>

                <div class="mb-3">
                    <label class="form-label">Họ tên</label>
                    <input type="text" name="customer_name" class="form-control"
                           value="{{ $order->customer_name }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Số điện thoại</label>
                    <input type="text" name="customer_phone" class="form-control"
                           value="{{ $order->customer_phone }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Địa chỉ</label>
                    <input type="text" name="customer_address" class="form-control"
                           value="{{ $order->customer_address }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Trạng thái đơn hàng</label>
                    <select name="status" class="form-select">
                        <option value="pending" {{ $order->status=='pending'?'selected':'' }}>Chờ xử lý</option>
                        <option value="processing" {{ $order->status=='processing'?'selected':'' }}>Đang xử lý</option>
                        <option value="completed" {{ $order->status=='completed'?'selected':'' }}>Hoàn thành</option>
                        <option value="cancelled" {{ $order->status=='cancelled'?'selected':'' }}>Hủy</option>
                    </select>
                </div>
            </div>

            <!-- SẢN PHẨM TRONG ĐƠN -->
            <div class="card p-4">
                <h5 class="mb-3">Sản phẩm trong đơn</h5>

                <table class="table table-bordered">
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

                            <td width="120px">
                                <input type="number"
                                       name="quantity[{{ $item->id }}]"
                                       class="form-control"
                                       min="1"
                                       value="{{ $item->quantity }}">
                            </td>

                            <td>{{ number_format($item->subtotal) }} đ</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <h4 class="text-end mt-3">
                    <strong>Tổng tiền hiện tại:</strong>
                    {{ number_format($order->total_amount) }} đ
                </h4>
            </div>

            <div class="text-end mt-4">
                <button class="btn btn-primary">Cập nhật đơn hàng</button>
            </div>
        </form>
    </div>
@endsection
