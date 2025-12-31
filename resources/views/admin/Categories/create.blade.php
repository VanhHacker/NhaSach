@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>➕ Thêm thể loại</h3>
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Tên thể loại</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Mô tả</label>
                <textarea name="description" class="form-control"></textarea>
            </div>
            <button class="btn btn-success">Lưu</button>
        </form>
    </div>
@endsection
