@extends('layouts.app')

@section('title', 'Chi tiết sách')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4">📖 Chi tiết sách</h2>

        <div class="card shadow-sm">
            <div class="row g-0">
                <div class="col-md-4 text-center p-3">
                    @if($book->image)
                        <img src="{{ asset('images/books/' . $book->image) }}" alt="{{ $book->title }}" class="img-fluid rounded" style="max-height: 300px; object-fit: cover;">
                    @else
                        <div class="text-muted fst-italic">Chưa có ảnh</div>
                    @endif
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h4 class="card-title mb-3">{{ $book->title }}</h4>

                        <p><strong>Tác giả:</strong> {{ $book->author }}</p>
                        <p><strong>Thể loại sách:</strong> {{ $book->category->name ?? 'Không có' }}</p>
                        <p><strong>Giá:</strong> {{ number_format($book->price, 0, ',', '.') }} ₫</p>
                        <p><strong>Tồn kho:</strong> {{ $book->stock }}</p>
                        <p><strong>Mô tả:</strong></p>
                        <p class="text-muted">{{ $book->description ?? 'Không có mô tả' }}</p>

                        <a href="{{ route('admin.books.index') }}" class="btn btn-secondary mt-3">⬅ Quay lại danh sách</a>
                        <a href="{{ route('admin.books.edit', $book->id) }}" class="btn btn-warning mt-3">✏️ Sửa sách</a>
                        <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger mt-3" onclick="return confirm('Xóa sách này?')">🗑️ Xóa</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
