@extends('layouts.app')

@section('title', 'Bảng điều khiển')

@section('content')
    <style>
        .stat-card {
            border-radius: 15px;
            color: white;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 22px rgba(0,0,0,0.25);
        }
    </style>

    <div class="container-fluid">
        <div class="row g-4">

            <!-- Sách -->
            <div class="col-md-3">
                <div class="card stat-card p-3" style="background: linear-gradient(135deg, #4f46e5, #6366f1);">
                    <div class="card-body text-center">
                        <i class="bi bi-book fs-1"></i>
                        <h5 class="card-title mt-3">Tổng số sách</h5>
                        <h3 class="fw-bold">{{ $totalBooks }}</h3>
                    </div>
                </div>
            </div>

            <!-- Thể loại -->
            <div class="col-md-3">
                <div class="card stat-card p-3" style="background: linear-gradient(135deg, #059669, #10b981);">
                    <div class="card-body text-center">
                        <i class="bi bi-tags fs-1"></i>
                        <h5 class="card-title mt-3">Tổng thể loại</h5>
                        <h3 class="fw-bold">{{ $totalCategories }}</h3>
                    </div>
                </div>
            </div>

{{--            <!-- Khách hàng -->--}}
{{--            <div class="col-md-3">--}}
{{--                //<div class="card stat-card p-3" style="background: linear-gradient(135deg, #f59e0b, #fbbf24);">--}}
{{--                    //<div class="card-body text-center">--}}
{{--                        //<i class="bi bi-people fs-1"></i>--}}
{{--                        //<h5 class="card-title mt-3">Tổng khách hàng</h5>--}}
{{--                        //<h3 class="fw-bold">{{ $totalCustomers }}</h3>--}}
{{--                    //</div>--}}
{{--                //</div>/div>--}}
{{--            </div>--}}



            <!-- Đơn hàng -->
            <div class="col-md-3">
                <div class="card stat-card p-3" style="background: linear-gradient(135deg, #dc2626, #ef4444);">
                    <div class="card-body text-center">
                        <i class="bi bi-bag-check fs-1"></i>
                        <h5 class="card-title mt-3">Tổng đơn hàng</h5>
                        <h3 class="fw-bold">{{ $totalOrders }}</h3>
                    </div>
                </div>
            </div>

        </div>

        <!-- Doanh thu -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card stat-card p-4" style="background: linear-gradient(135deg, #0ea5e9, #06b6d4);">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">Tổng doanh thu</h4>
                            <h2 class="fw-bold">{{ number_format($totalRevenue, 0, ',', '.') }} đ</h2>
                        </div>
                        <i class="bi bi-currency-dollar fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
