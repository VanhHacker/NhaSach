@extends('layouts.app')

@section('title', 'Danh sách sách')

@section('content')
    <div class="p-4">
        <h2 class="fw-bold mb-4">📚 Danh sách Sách</h2>

        {{-- 🔍 Thanh tìm kiếm và lọc --}}
        <form method="GET" action="{{ route('admin.books.index') }}" class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control shadow-sm"
                       placeholder="Tìm theo tên hoặc tác giả..."
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <select name="category_id" class="form-select shadow-sm">
                    <option value="">-- Tất cả danh mục --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary shadow-sm">
                    <i class="bi bi-search"></i> Tìm kiếm
                </button>
            </div>

            <div class="col-md-2 d-grid">
                <a href="{{ route('admin.books.index') }}" class="btn btn-secondary shadow-sm">
                    <i class="bi bi-x-circle"></i> Xóa lọc
                </a>
            </div>
        </form>

        {{-- ➕ Nút thêm sách --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="text-secondary fw-semibold mb-0">Tổng số: {{ $books->count() }} sách</h5>
            <a href="{{ route('admin.books.create') }}" class="btn btn-success shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Thêm Sách
            </a>
        </div>

        {{-- 📋 Bảng dữ liệu --}}
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-dark text-center">
                    <tr>
                        <th>ID</th>
                        <th>Ảnh</th>
                        <th>Tên sách</th>
                        <th>Tác giả</th>
                        <th>Giá</th>
                        <th>Tồn kho</th>
                        <th>Danh mục</th>
                        <th>Thao tác</th>
                    </tr>
                    </thead>
                    <tbody class="text-center">
                    @forelse($books as $book)
                        <tr>
                            <td>{{ $book->id }}</td>
                            <td>
                                @if($book->image)
                                    <img src="{{ asset('images/books/' . $book->image) }}"
                                         alt="{{ $book->title }}"
                                         width="70" height="90"
                                         class="rounded shadow-sm"
                                         style="object-fit: cover;">
                                @else
                                    <span class="text-muted fst-italic">Chưa có ảnh</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $book->title }}</td>
                            <td>{{ $book->author?->name ?? 'Chưa có tác giả' }}</td>
                            <td class="text-success fw-semibold">{{ number_format($book->price, 0, ',', '.') }} ₫</td>
                            <td>
                                @if($book->stock > 5)
                                    <span class="badge bg-success">{{ $book->stock }}</span>
                                @elseif($book->stock > 0)
                                    <span class="badge bg-warning text-dark">{{ $book->stock }}</span>
                                @else
                                    <span class="badge bg-danger">Hết hàng</span>
                                @endif
                            </td>
                            <td>{{ $book->category->name ?? 'Không có' }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.books.show', $book->id) }}"
                                       class="btn btn-info btn-sm text-white shadow-sm" title="Xem">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.books.edit', $book->id) }}"
                                       class="btn btn-warning btn-sm shadow-sm" title="Sửa">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('admin.books.destroy', $book->id) }}"
                                          method="POST" onsubmit="return confirm('Xóa sách này?')" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm shadow-sm" title="Xóa">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-muted py-4">Không tìm thấy sách nào.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
