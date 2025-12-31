@extends('layouts.app')

@section('title', 'Thêm Sách Mới')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4">📘 Thêm Sách Mới</h2>

        <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="border p-4 rounded shadow-sm bg-light">
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label">Tên sách</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
            </div>

            <div class="mb-3">
                <label for="author" class="form-label">Tác giả</label>
                <input type="text" name="author" class="form-control" value="{{ old('author') }}" required>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Giá (₫)</label>
                <input type="number" name="price" class="form-control" value="{{ old('price') }}" required min="0">
            </div>

            <div class="mb-3">
                <label for="stock" class="form-label">Số lượng tồn kho</label>
                <input type="number" name="stock" class="form-control" value="{{ old('stock') }}" required min="0">
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Danh mục</label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Chọn danh mục --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Ảnh sách</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            <button type="submit" class="btn btn-success">💾 Lưu sách</button>
            <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">⬅ Quay lại</a>
        </form>
    </div>
@endsection
