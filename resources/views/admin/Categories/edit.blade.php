@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>✏️ Chỉnh sửa thể loại</h3>
        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Tên thể loại</label>
                <input type="text" name="name" class="form-control" value="{{ $category->name }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea name="description" class="form-control">{{ $category->description }}</textarea>
            </div>
            <button class="btn btn-primary">Cập nhật</button>
        </form>
    </div>
@endsection
