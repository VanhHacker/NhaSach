@extends('layouts.app')

@section('title', 'Thêm Sách Mới')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4">📘 Thêm Sách Mới</h2>

        {{-- Hiển thị lỗi --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('admin.books.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="card p-4 shadow-sm">

            @csrf

            {{-- TÊN SÁCH --}}
            <div class="mb-3">
                <label class="form-label">Tên sách <span class="text-danger">*</span></label>
                <input
                    type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title') }}"
                    required>
            </div>

            {{-- TÁC GIẢ --}}
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Chọn tác giả (có sẵn)</label>
                    <select name="author_id" id="author_id" class="form-select">
                        <option value="">-- Chọn tác giả --</option>
                        @foreach ($authors as $author)
                            <option
                                value="{{ $author->id }}"
                                {{ old('author_id') == $author->id ? 'selected' : '' }}>
                                {{ $author->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Hoặc nhập tác giả mới</label>
                    <input
                        type="text"
                        name="author_name"
                        id="author_name"
                        class="form-control"
                        value="{{ old('author_name') }}"
                        placeholder="Nhập tên tác giả nếu chưa có">
                </div>
            </div>

            {{-- GIÁ --}}
            <div class="mb-3">
                <label class="form-label">Giá bán (₫) <span class="text-danger">*</span></label>
                <input
                    type="number"
                    name="price"
                    class="form-control"
                    value="{{ old('price') }}"
                    min="0"
                    required>
            </div>

            {{-- TỒN KHO --}}
            <div class="mb-3">
                <label class="form-label">Số lượng tồn kho <span class="text-danger">*</span></label>
                <input
                    type="number"
                    name="stock"
                    class="form-control"
                    value="{{ old('stock', 0) }}"
                    min="0"
                    required>
            </div>

            {{-- DANH MỤC --}}
            <div class="mb-3">
                <label class="form-label">Danh mục <span class="text-danger">*</span></label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Chọn danh mục --</option>
                    @foreach($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- ẢNH --}}
            <div class="mb-3">
                <label class="form-label">Ảnh sách</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            {{-- NÚT --}}
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    💾 Lưu sách
                </button>
                <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">
                    ⬅ Quay lại
                </a>
            </div>
        </form>
    </div>

    {{-- ✅ JS ĐÚNG CHUẨN --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const authorSelect = document.getElementById('author_id');
            const authorInput  = document.getElementById('author_name');

            function toggleAuthorInput() {
                if (authorSelect.value) {
                    authorInput.value = '';
                    authorInput.disabled = true;
                } else {
                    authorInput.disabled = false;
                }
            }

            authorSelect.addEventListener('change', toggleAuthorInput);

            authorInput.addEventListener('input', () => {
                if (authorInput.value.trim() !== '') {
                    authorSelect.value = '';
                    authorInput.disabled = false;
                }
            });

            // xử lý khi load lại form (validate fail)
            toggleAuthorInput();
        });
    </script>
@endsection
