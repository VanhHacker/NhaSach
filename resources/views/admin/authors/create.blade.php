@extends('layouts.app')

@section('title', 'Thêm tác giả')

@section('content')
    <div class="card p-4">
        <h5 class="mb-3">➕ Thêm tác giả</h5>

        <form method="POST" action="{{ route('admin.authors.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Tên tác giả *</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tiểu sử</label>
                <textarea name="bio" class="form-control" rows="4"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="1" selected>Hoạt động</option>
                    <option value="0">Ẩn</option>
                </select>
            </div>

            <button class="btn btn-primary">Lưu</button>
            <a href="{{ route('admin.authors.index') }}" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
@endsection
