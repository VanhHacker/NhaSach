@extends('layouts.app')

@section('title', 'Sửa Sách')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4">✏️ Sửa Sách</h2>

        <form action="{{ route('admin.books.update', $book->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="border p-4 rounded shadow-sm bg-light">

            @csrf
            @method('PUT')

            {{-- 📘 Tên sách --}}
            <div class="mb-3">
                <label class="form-label">Tên sách</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title', $book->title) }}"
                       required>
            </div>

            {{-- 👤 Chọn tác giả --}}
            <div class="mb-3">
                <label class="form-label">Chọn tác giả (có sẵn)</label>
                <select name="author_id"
                        id="author_id"
                        class="form-select">
                    <option value="">-- Chọn tác giả --</option>
                    @foreach ($authors as $author)
                        <option value="{{ $author->id }}"
                            {{ old('author_id', $book->author_id) == $author->id ? 'selected' : '' }}>
                            {{ $author->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- ✍️ Nhập tác giả mới --}}
            <div class="mb-3">
                <label class="form-label">Hoặc nhập tác giả mới</label>
                <input type="text"
                       name="author_name"
                       id="author_name"
                       class="form-control"
                       placeholder="Nhập tên tác giả nếu chưa có"
                       value="{{ old('author_name') }}">
            </div>

            {{-- 💰 Giá --}}
            <div class="mb-3">
                <label class="form-label">Giá (₫)</label>
                <input type="number"
                       name="price"
                       class="form-control"
                       min="0"
                       value="{{ old('price', $book->price) }}"
                       required>
            </div>

            {{-- 📦 Tồn kho --}}
            <div class="mb-3">
                <label class="form-label">Số lượng tồn kho</label>
                <input type="number"
                       name="stock"
                       class="form-control"
                       min="0"
                       value="{{ old('stock', $book->stock) }}"
                       required>
            </div>

            {{-- 📂 Danh mục --}}
            <div class="mb-3">
                <label class="form-label">Danh mục</label>
                <select name="category_id"
                        class="form-select"
                        required>
                    <option value="">-- Chọn danh mục --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- 🖼 Ảnh --}}
            <div class="mb-3">
                <label class="form-label">Ảnh sách</label>
                <input type="file" name="image" class="form-control" accept="image/*">

                @if($book->image)
                    <div class="mt-2">
                        <img src="{{ asset('images/books/' . $book->image) }}"
                             width="90"
                             class="rounded shadow-sm">
                    </div>
                @endif
            </div>

            {{-- 🔘 Nút --}}
            <button type="submit" class="btn btn-warning">💾 Cập nhật</button>
            <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">⬅ Quay lại</a>
        </form>
    </div>

    {{-- 🧠 JS xử lý chọn / nhập tác giả --}}
    <script>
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

        // Khi load trang
        toggleAuthorInput();

        authorSelect.addEventListener('change', toggleAuthorInput);

        authorInput.addEventListener('input', () => {
            if (authorInput.value.trim() !== '') {
                authorSelect.value = '';
                authorInput.disabled = false;
            }
        });
    </script>
@endsection
