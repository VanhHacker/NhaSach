@extends('layouts.app')

@section('title', 'Danh sách tác giả')

@section('content')
    <div class="p-4">
        <h2 class="fw-bold mb-4">✍️ Danh sách Tác giả</h2>

        {{-- 🔍 Tìm kiếm --}}
        <form method="GET" action="{{ route('admin.authors.index') }}" class="row g-3 mb-4">
            <div class="col-md-4">
                <input
                    type="text"
                    name="search"
                    class="form-control shadow-sm"
                    placeholder="Tìm theo tên tác giả..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="col-md-2 d-grid">
                <button class="btn btn-primary shadow-sm">
                    <i class="bi bi-search"></i> Tìm kiếm
                </button>
            </div>

            <div class="col-md-2 d-grid">
                <a href="{{ route('admin.authors.index') }}" class="btn btn-secondary shadow-sm">
                    <i class="bi bi-x-circle"></i> Xóa lọc
                </a>
            </div>
        </form>

        {{-- ➕ Tổng số + Thêm --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="text-secondary fw-semibold mb-0">
                Tổng số: {{ $authors->total() }} tác giả
            </h5>

            <a href="{{ route('admin.authors.create') }}" class="btn btn-success shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Thêm Tác giả
            </a>
        </div>

        {{-- 📋 Bảng --}}
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-dark">
                    <tr>
                        <th class="text-center" style="width:80px">ID</th>
                        <th class="text-start">Tên tác giả</th>
                        <th class="text-center" style="width:140px">Số sách</th>
                        <th class="text-start">Tiểu sử</th>
                        <th class="text-center" style="width:160px">Thao tác</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($authors as $author)
                        <tr>
                            <td class="text-center">{{ $author->id }}</td>

                            <td class="fw-semibold text-start">
                                {{ $author->name }}
                            </td>

                            {{-- 📚 Số sách (CLICK ĐƯỢC) --}}
                            <td class="text-center">
                                @if ($author->books_count > 0)
                                    <a
                                        href="{{ route('admin.books.index', ['author_id' => $author->id]) }}"
                                        class="badge bg-info text-decoration-none"
                                        title="Xem {{ $author->books_count }} sách của {{ $author->name }}"
                                    >
                                        {{ $author->books_count }} sách
                                    </a>
                                @else
                                    <span class="badge bg-secondary">0 sách</span>
                                @endif
                            </td>

                            <td class="text-start">
                                {{ $author->bio ?: '—' }}
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    {{-- ✏️ Sửa --}}
                                    <a href="{{ route('admin.authors.edit', $author) }}"
                                       class="btn btn-warning btn-sm shadow-sm"
                                       title="Sửa">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    {{-- ❌ Xóa --}}
                                    @if ($author->books_count > 0)
                                        <button
                                            class="btn btn-danger btn-sm shadow-sm"
                                            disabled
                                            title="Không thể xóa – đang có {{ $author->books_count }} sách">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @else
                                        <form action="{{ route('admin.authors.destroy', $author) }}"
                                              method="POST"
                                              onsubmit="return confirm('Xác nhận xóa tác giả này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm shadow-sm">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Không tìm thấy tác giả nào.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 📄 Phân trang --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $authors->links() }}
        </div>
    </div>
@endsection
