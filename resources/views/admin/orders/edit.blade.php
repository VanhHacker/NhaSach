@extends('layouts.app')

@section('title', 'Sửa đơn hàng')

@section('content')
    <div class="p-4">
        <h2 class="fw-bold mb-4">
            ✏️ Sửa đơn hàng #{{ $order->id }}
        </h2>

        {{-- Quay lại --}}
        <a href="{{ route('admin.orders.show', $order) }}"
           class="btn btn-secondary mb-3">
            ← Quay lại chi tiết
        </a>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                    @csrf
                    @method('PUT')

                    {{-- Tên khách hàng --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tên khách hàng</label>
                        <input type="text"
                               name="customer_name"
                               class="form-control"
                               value="{{ old('customer_name', $order->customer_name) }}"
                               required>
                    </div>

                    {{-- SĐT --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Số điện thoại</label>
                        <input type="text"
                               name="customer_phone"
                               class="form-control"
                               value="{{ old('customer_phone', $order->customer_phone) }}"
                               required>
                    </div>

                    {{-- Địa chỉ --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Địa chỉ</label>
                        <textarea name="customer_address"
                                  class="form-control"
                                  rows="2">{{ old('customer_address', $order->customer_address) }}</textarea>
                    </div>

                    {{-- Trạng thái --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Trạng thái đơn hàng</label>
                        <select name="status" class="form-select" required>
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>
                                Chờ xử lý
                            </option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>
                                Đang xử lý
                            </option>
                            <option value="shipping" {{ $order->status === 'shipping' ? 'selected' : '' }}>
                                Đang vận chuyển
                            </option>
                            <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>
                                Hoàn thành
                            </option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>
                                Đã hủy
                            </option>
                        </select>

                    </div>



                    <button class="btn btn-primary">
                        💾 Lưu thay đổi
                    </button>
                </form>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('orderStatus').addEventListener('change', function () {
            if (this.value === 'cancelled') {
                if (!confirm('⚠️ Bạn chắc chắn muốn HỦY đơn hàng này? Hành động này không thể hoàn tác!')) {
                    this.value = '{{ $order->status }}';
                }
            }

            if (this.value === 'completed') {
                if (!confirm('✅ Xác nhận hoàn thành đơn hàng? Kho sẽ bị trừ.')) {
                    this.value = '{{ $order->status }}';
                }
            }
        });
    </script>

@endsection
