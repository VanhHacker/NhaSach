@extends('layouts.app')

@section('title', 'Chi tiết đơn hàng')

@section('content')
    <div class="container">
        <h2 class="mb-4">🧾 Chi tiết đơn hàng #{{ $order->id }}</h2>
        <div class="d-flex gap-2 mb-3">
            {{-- Quay lại --}}
            <a href="{{ route('admin.orders.index') }}"
               class="btn btn-secondary">
                ← Quay lại danh sách
            </a>

            {{-- ✏️ Sửa đơn hàng --}}
            @if(!in_array($order->status, ['completed', 'cancelled']))
                <a href="{{ route('admin.orders.edit', $order) }}"
                   class="btn btn-warning">
                    <i class="bi bi-pencil-square me-1"></i>
                    Sửa đơn hàng
                </a>
            @endif
        </div>


        {{-- Thông tin khách hàng --}}
        <div class="card mb-3">
            <div class="card-body">
                <p><strong>Khách hàng:</strong> {{ $order->customer_name }}</p>
                <p><strong>SĐT:</strong> {{ $order->customer_phone }}</p>
                <p><strong>Địa chỉ:</strong> {{ $order->customer_address ?? '—' }}</p>
                <p>
                    <strong>Trạng thái:</strong>
                    <span class="badge bg-info">{{ $order->status }}</span>
                </p>
            </div>
        </div>

        {{-- Danh sách sản phẩm --}}
        <div class="card mb-3">
            <div class="card-body">
                <h5>Sản phẩm trong đơn</h5>

                @if($order->items->count())
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>Sách</th>
                            <th>Số lượng</th>
                            <th>Giá</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->book->title }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->price) }} đ</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-muted">Chưa có sản phẩm</p>
                @endif
            </div>
        </div>

        {{-- Tổng tiền --}}
        <h4 class="text-end text-success">
            Tổng tiền: {{ number_format($order->total_amount) }} đ
        </h4>


    </div>
@endsection
