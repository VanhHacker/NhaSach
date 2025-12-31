@extends('layouts.app')

@section('title', 'Chỉnh sửa sách')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4">✏️ Chỉnh Sửa Sách</h2>

        <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="border p-4 rounded shadow-sm bg-light">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label">Tên sách</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}" required>
            </div>

            <div class="mb-3">
                <label for="author" class="form-label">Tác giả</label>
                <input type="text" name="author" class="form-control" value="{{ old('author', $book->author) }}" required>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Giá (₫)</label>
                <input type="number" name="price" class="form-control" value="{{ old('price', $book->price) }}" required min="0">
            </div>

            <div class="mb-3">
                <label for="stock" class="form-label">Số lượng tồn kho</label>
                <input type="number" name="stock" class="form-control" value="{{ old('stock', $book->stock) }}" required min="0">
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Danh mục</label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Chọn danh mục --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $book->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Ảnh sách</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                @if($book->image)
                    <div class="mt-3">
                        <p class="text-muted mb-1">Ảnh hiện tại:</p>
                        <img src="{{ asset('images/books/' . $book->image) }}" alt="{{ $book->title }}" width="120" height="150" style="object-fit: cover;">
                    </div>
                @endif
            </div>

            <button type="submit" class="btn btn-primary">💾 Cập nhật</button>
            <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">⬅ Quay lại</a>
        </form>
    </div>
@endsection

