@extends('layouts.app')

@section('title', 'Danh sách thể loại')

@section('content')
    <div class="p-4">
        <h2 class="fw-bold mb-4">📚 Danh sách Thể loại</h2>

        {{-- 🔍 Thanh tìm kiếm --}}
        <form method="GET" action="{{ route('admin.categories.index') }}" class="row g-3 mb-4">
            <div class="col-md-4">
                <input
                    type="text"
                    name="search"
                    class="form-control shadow-sm"
                    placeholder="Tìm theo tên thể loại..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="col-md-2 d-grid">
                <button class="btn btn-primary shadow-sm">
                    <i class="bi bi-search"></i> Tìm kiếm
                </button>
            </div>

            <div class="col-md-2 d-grid">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary shadow-sm">
                    <i class="bi bi-x-circle"></i> Xóa lọc
                </a>
            </div>
        </form>

        {{-- ➕ Tổng số + Thêm --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="text-secondary fw-semibold mb-0">
                Tổng số: {{ $categories->total() }} thể loại
            </h5>

            <a href="{{ route('admin.categories.create') }}" class="btn btn-success shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Thêm Thể loại
            </a>
        </div>

        {{-- 📋 Bảng --}}
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-dark">
                    <tr>
                        <th class="text-center" style="width:80px">ID</th>
                        <th class="text-start">Tên thể loại</th>
                        <th class="text-center" style="width:140px">Số sách</th>
                        <th class="text-start">Mô tả</th>
                        <th class="text-center" style="width:160px">Thao tác</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($categories as $category)
                        <tr>
                            {{-- ID --}}
                            <td class="text-center">
                                {{ $category->id }}
                            </td>

                            {{-- Tên --}}
                            <td class="fw-semibold text-start">
                                {{ $category->name }}
                            </td>

                            {{-- 📚 Số sách (CLICK ĐƯỢC) --}}
                            <td class="text-center">
                                @if ($category->books_count > 0)
                                    <a
                                        href="{{ route('admin.books.index', ['category_id' => $category->id]) }}"
                                        class="badge bg-info text-decoration-none"
                                        title="Xem {{ $category->books_count }} sách thuộc thể loại {{ $category->name }}"
                                    >
                                        {{ $category->books_count }} sách
                                    </a>
                                @else
                                    <span class="badge bg-secondary">0 sách</span>
                                @endif
                            </td>

                            {{-- Mô tả --}}
                            <td class="text-start">
                                {{ $category->description ?: '—' }}
                            </td>

                            {{-- Thao tác --}}
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">

                                    {{-- ✏️ Sửa --}}
                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                       class="btn btn-warning btn-sm shadow-sm"
                                       title="Sửa">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    {{-- ❌ Xóa --}}
                                    @if ($category->books_count > 0)
                                        {{-- Disable nếu có sách --}}
                                        <button
                                            class="btn btn-danger btn-sm shadow-sm"
                                            disabled
                                            title="Không thể xóa – đang có {{ $category->books_count }} sách">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @else
                                        {{-- Cho phép xóa --}}
                                        <form action="{{ route('admin.categories.destroy', $category) }}"
                                              method="POST"
                                              onsubmit="return confirm('Xác nhận xóa thể loại này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm shadow-sm" title="Xóa">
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
                                Không tìm thấy thể loại nào.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 📄 Phân trang --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $categories->links() }}
        </div>
    </div>
@endsection
