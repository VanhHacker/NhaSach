@extends('layouts.app')

@section('content')
    <h2>Tạo đơn hàng</h2>

    <form method="POST" action="{{ route('admin.orders.store') }}">
        @csrf

        <h4>Thông tin khách hàng</h4>

        <div class="mb-3">
            <label>Tên khách hàng</label>
            <input type="text" name="customer_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Số điện thoại</label>
            <input type="text" name="customer_phone" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Địa chỉ</label>
            <input type="text" name="customer_address" class="form-control">
        </div>

        <h4>Sản phẩm</h4>

        <table class="table" id="itemsTable">
            <tr>
                <th>Sách</th>
                <th>SL</th>
                <th></th>
            </tr>

            <tr>
                <td>
                    <select name="book_id[]" class="form-control" required>
                        <option value="">-- Chọn sách --</option>
                        @foreach ($books as $book)
                            <option value="{{ $book->id }}">{{ $book->title }} ({{ number_format($book->price) }}đ)</option>
                        @endforeach
                    </select>
                </td>

                <td><input type="number" name="quantity[]" class="form-control" value="1" min="1" required></td>

                <td><button type="button" class="btn btn-danger removeRow">X</button></td>
            </tr>
        </table>

        <button type="button" id="addRow" class="btn btn-secondary mb-3">+ Thêm sách</button>

        <div class="mb-3">
            <label>Trạng thái</label>
            <select name="status" class="form-control">
                <option value="pending">Chờ xử lý</option>
                <option value="processing">Đang xử lý</option>
                <option value="shipping">Đang giao hàng</option>
                <option value="completed">Hoàn thành</option>
                <option value="cancelled">Hủy</option>
            </select>
        </div>

        <button class="btn btn-primary">Tạo đơn</button>
    </form>

    <script>
        document.getElementById('addRow').onclick = function () {
            let row = `
    <tr>
        <td>
            <select name="book_id[]" class="form-control" required>
                <option value="">-- Chọn sách --</option>
                @foreach ($books as $book)
            <option value="{{ $book->id }}">{{ $book->title }} ({{ number_format($book->price) }}đ)</option>
                @endforeach
            </select>
        </td>
        <td><input type="number" name="quantity[]" class="form-control" value="1" min="1" required></td>
        <td><button type="button" class="btn btn-danger removeRow">X</button></td>
    </tr>`;
            document.getElementById('itemsTable').insertAdjacentHTML('beforeend', row);
        };

        document.addEventListener('click', function(e){
            if (e.target.classList.contains('removeRow')) {
                e.target.closest('tr').remove();
            }
        });
    </script>
@endsection
