@extends('admin.layouts.master')

@section('title','Thống kê')

@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Thống kê hệ thống</h1>

    <!-- Row -->
    <div class="row">

        <!-- Doanh thu theo tháng -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Doanh thu theo tháng</h6>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Sản phẩm bán chạy -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Sản phẩm bán chạy</h6>
                </div>
                <div class="card-body">
                    <canvas id="productChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Danh mục bán chạy -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">Danh mục bán chạy</h6>
                </div>
                <div class="card-body">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Tồn kho -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-warning">Tồn kho</h6>
                </div>
                <div class="card-body">
                    <canvas id="stockChart"></canvas>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>
<script>
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: @json($revenueByMonth->pluck('month')),
        datasets: [{ label: 'Doanh thu', data: @json($revenueByMonth->pluck('total')), borderColor:'blue', fill:false }]
    }
});

new Chart(document.getElementById('productChart'), {
    type: 'bar',
    data: {
        labels: @json($bestProducts->map(fn($p)=> optional($p->product)->tensanpham)),
        datasets: [{ label: 'Số lượng bán', data: @json($bestProducts->pluck('total')), backgroundColor:'green' }]
    }
});

new Chart(document.getElementById('categoryChart'), {
    type: 'pie',
    data: {
        labels: @json($bestCategories->map(fn($c)=> optional($c->category)->tendanhmuc)),
        datasets: [{ data: @json($bestCategories->pluck('total')), backgroundColor:['red','blue','yellow','purple','orange'] }]
    }
});

new Chart(document.getElementById('stockChart'), {
    type: 'bar',
    data: {
        labels: @json($stock->pluck('tensanpham')),
        datasets: [{ label: 'Tồn kho', data: @json($stock->pluck('soluong')), backgroundColor:'orange' }]
    },
    options: { indexAxis:'y' }
});
</script>
@endsection
