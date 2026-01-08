@extends('layouts.app')

@section('title', 'Danh sách đơn hàng')

@section('content')
    <div class="p-4">
        <h2 class="fw-bold mb-4">🧾 Danh sách Đơn hàng</h2>

        {{-- 🔍 Tìm kiếm + Lọc --}}
        <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-3 mb-4">
            <div class="col-md-4">
                <input
                    type="text"
                    name="search"
                    class="form-control shadow-sm"
                    placeholder="Tìm theo tên hoặc SĐT khách hàng"
                    value="{{ request('search') }}"
                >
            </div>

            {{-- 🔎 Lọc trạng thái --}}
            <div class="col-md-3">
                <select name="status" class="form-select shadow-sm">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                        Chờ xử lý
                    </option>
                    <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>
                        Đang xử lý
                    </option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>
                        Hoàn thành
                    </option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>
                        Đã hủy
                    </option>
                </select>
            </div>

            <div class="col-md-2 d-grid">
                <button class="btn btn-primary shadow-sm">
                    <i class="bi bi-search"></i> Lọc
                </button>
            </div>

            <div class="col-md-2 d-grid">
                <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary shadow-sm">
                    <i class="bi bi-x-circle"></i> Xóa lọc
                </a>
            </div>
        </form>

        {{-- ➕ Tổng số + Tạo --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="text-secondary fw-semibold mb-0">
                Tổng số: {{ $orders->total() }} đơn hàng
            </h5>

            <a href="{{ route('admin.orders.create') }}"
               class="btn btn-success shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Tạo đơn hàng
            </a>

        </div>

        {{-- 📋 Bảng --}}
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-dark text-center">
                    <tr>
                        <th style="width:90px">Mã đơn</th>
                        <th class="text-start">Khách hàng</th>
                        <th style="width:140px">Tổng tiền</th>
                        <th style="width:140px">Trạng thái</th>
                        <th style="width:140px">Ngày tạo</th>
                        <th style="width:120px">Thao tác</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td class="text-center fw-semibold">
                                #{{ $order->id }}
                            </td>

                            <td class="text-start">
                                <div class="fw-semibold">{{ $order->customer_name }}</div>
                                <small class="text-muted">{{ $order->customer_phone }}</small>
                            </td>

                            <td class="text-center text-success fw-semibold">
                                {{ number_format($order->total_amount, 0, ',', '.') }} đ
                            </td>

                            {{-- 🎯 Trạng thái --}}
                            <td class="text-center">
                                @switch($order->status)
                                    @case('pending')
                                        <span class="badge bg-secondary">Chờ xử lý</span>
                                        @break
                                    @case('processing')
                                        <span class="badge bg-warning text-dark">Đang xử lý</span>
                                        @break
                                    @case('shipping')
                                        <span class="badge bg-info">Đang vận chuyển</span>
                                        @break
                                    @case('completed')
                                        <span class="badge bg-success">Hoàn thành</span>
                                        @break
                                    @case('cancelled')
                                        <span class="badge bg-danger">Đã hủy</span>
                                        @break
                                @endswitch


                            </td>

                            <td class="text-center">
                                {{ $order->created_at->format('d/m/Y') }}
                            </td>

                            {{-- 🔧 Thao tác --}}
                            <td class="text-center">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="btn btn-info btn-sm text-white shadow-sm"
                                   title="Xem chi tiết">
                                    <i class="bi bi-eye"></i>
                                </a>

                                @if ($order->status === 'cancelled')
                                    <small class="d-block text-danger fst-italic mt-1">
                                        Đơn đã hủy
                                    </small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Không tìm thấy đơn hàng nào.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 📄 Phân trang --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $orders->links() }}
        </div>
    </div>
@endsection
