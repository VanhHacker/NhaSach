@extends('layouts.app')

@section('title', 'Nhập kho')

@section('content')
    <div class="container py-4">

        <h3 class="mb-4">📦 Nhập sách vào kho</h3>

        {{-- Lỗi validate --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM --}}
        <form action="{{ route('admin.inventories.store') }}"
              method="POST"
              autocomplete="off">

            @csrf

            <div class="card shadow-sm">
                <div class="card-body">

                    {{-- TÊN SÁCH --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Tên sách <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="title"
                               class="form-control"
                               value="{{ old('title') }}"
                               required>
                    </div>

                    {{-- TÁC GIẢ --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Tác giả <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="author"
                               class="form-control"
                               value="{{ old('author') }}"
                               required>

                    {{-- DANH MỤC --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Danh mục</label>
                        <select name="category_id" class="form-select">
                            <option value="">-- Chọn danh mục --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- SỐ LƯỢNG --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Số lượng <span class="text-danger">*</span>
                        </label>
                        <input type="number"
                               name="quantity"
                               class="form-control"
                               min="1"
                               value="{{ old('quantity', 1) }}"
                               required>
                    </div>

                    {{-- GIÁ NHẬP --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Giá nhập (VNĐ) <span class="text-danger">*</span>
                        </label>
                        <input type="number"
                               name="import_price"
                               class="form-control"
                               min="0"
                               step="1000"
                               value="{{ old('import_price') }}"
                               required>
                    </div>

                    {{-- TRẠNG THÁI --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trạng thái</label>
                        <select name="status" class="form-select">
                            <option value="pending">Chờ duyệt</option>
                            <option value="approved">Duyệt & đưa vào bán</option>
                        </select>
                    </div>

                    {{-- GHI CHÚ --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ghi chú</label>
                        <textarea name="note"
                                  class="form-control"
                                  rows="3">{{ old('note') }}</textarea>
                    </div>

                    {{-- NÚT --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            💾 Nhập kho
                        </button>

                        <a href="{{ route('admin.inventories.index') }}"
                           class="btn btn-outline-secondary">
                            ⬅ Quay lại
                        </a>
                    </div>

                </div>
            </div>

        </form>
    </div>
@endsection
