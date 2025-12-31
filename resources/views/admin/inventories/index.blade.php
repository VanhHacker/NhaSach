@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">📦 Quản lý kho</h3>
            <a href="{{ route('admin.inventories.create') }}" class="btn btn-primary">
                + Nhập kho
            </a>
        </div>

        {{-- Table --}}
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-bordered table-hover mb-0 align-middle">
                    <thead class="table-light text-center">
                    <tr>
                        <th>Tên sách</th>
                        <th>Danh mục</th>
                        <th>Số lượng tồn</th>
                        <th>Giá nhập</th>
                        <th>Trạng thái</th>
                        <th width="150">Hành động</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($inventories as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->book->title }}</strong>
                            </td>

                            <td class="text-center">
                                {{ $item->book->category->name ?? '—' }}
                            </td>

                            <td class="text-center">
                                {{ $item->quantity }}
                            </td>

                            <td class="text-end">
                                {{ number_format($item->import_price) }} đ
                            </td>

                            <td class="text-center">
                                @if($item->quantity > 0)
                                    <span class="badge bg-success">Còn hàng</span>
                                @else
                                    <span class="badge bg-danger">Hết hàng</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.inventories.edit', $item->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Sửa
                                </a>

                                <form action="{{ route('admin.inventories.destroy', $item->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Bạn chắc chắn muốn xóa?')">
                                        Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Chưa có dữ liệu kho
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $inventories->links() }}
        </div>

    </div>
@endsection
