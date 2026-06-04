@extends('admin.layouts.master')

@section('title', 'Dashboard')

@section('content')
    <div class="container-fluid">

        <!-- KPI Cards -->
        <div class="row mb-4" id="kpi-cards">
            <div class="col-md-3">
                <div class="card bg-primary text-white shadow h-100 py-2 kpi-card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-xs font-weight-bold">Tổng doanh thu</div>
                            <div class="h5 mb-0 font-weight-bold" id="kpi-revenue">0 VNĐ</div>
                        </div>
                        <i class="fas fa-dollar-sign fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white shadow h-100 py-2 kpi-card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-xs font-weight-bold">Tổng đơn hàng</div>
                            <div class="h5 mb-0 font-weight-bold" id="kpi-orders">0</div>
                        </div>
                        <i class="fas fa-shopping-cart fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white shadow h-100 py-2 kpi-card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-xs font-weight-bold">Tổng khách hàng</div>
                            <div class="h5 mb-0 font-weight-bold" id="kpi-customers">0</div>
                        </div>
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white shadow h-100 py-2 kpi-card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-xs font-weight-bold">Tổng sản phẩm</div>
                            <div class="h5 mb-0 font-weight-bold" id="kpi-products">0</div>
                        </div>
                        <i class="fas fa-box fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bộ lọc -->
        <div class="mb-3">
            <select id="filter" class="form-control w-auto">
                <option value="7days">7 ngày gần nhất</option>
                <option value="30days" selected>30 ngày gần nhất</option>
                <option value="month">Tháng này</option>
                <option value="year">Năm nay</option>
            </select>
        </div>

        <!-- Biểu đồ -->
        <div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-header">Doanh thu theo thời gian</div>
            <div class="card-body">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-header">Đơn hàng theo thời gian</div>
            <div class="card-body">
                <canvas id="ordersChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-header">Doanh thu theo thương hiệu</div>
            <div class="card-body">
                <canvas id="brandChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-header">Top 5 sản phẩm bán chạy</div>
            <div class="card-body">
                <canvas id="topProductsChart"></canvas>
            </div>
        </div>
    </div>
</div>


        <!-- Đơn hàng mới nhất -->
        <div class="card mt-4">
            <div class="card-header">10 đơn hàng mới nhất</div>
            <div class="card-body">
                <table class="table table-bordered" id="latestOrdersTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Khách hàng</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>
<script>
let revenueChart, ordersChart, brandChart, topProductsChart;

// Hàm tạo màu ngẫu nhiên cho doughnut chart
function generateColors(count) {
    const colors = [];
    for(let i=0;i<count;i++){
        colors.push(`hsl(${Math.floor(Math.random()*360)},70%,60%)`);
    }
    return colors;
}

function loadDashboard(filter='30days') {
    $.get("{{ route('admin.dashboard.data') }}",{filter},function(res){
        // KPI
        $('#kpi-revenue').text(res.kpi.totalRevenue.toLocaleString()+' VNĐ');
        $('#kpi-orders').text(res.kpi.totalOrders);
        $('#kpi-customers').text(res.kpi.totalCustomers);
        $('#kpi-products').text(res.kpi.totalProducts);

        // Destroy old charts nếu có
        if(revenueChart) revenueChart.destroy();
        if(ordersChart) ordersChart.destroy();
        if(brandChart) brandChart.destroy();
        if(topProductsChart) topProductsChart.destroy();

        // Doanh thu line chart
        revenueChart = new Chart(document.getElementById('revenueChart'), {
            type:'line',
            data:{
                labels: res.revenue.map(r=>r.date),
                datasets:[{label:'Doanh thu',data:res.revenue.map(r=>r.total),borderColor:'blue',fill:false}]
            }
        });

        // Đơn hàng bar chart
        ordersChart = new Chart(document.getElementById('ordersChart'), {
            type:'bar',
            data:{
                labels: res.orders.map(r=>r.date),
                datasets:[{label:'Đơn hàng',data:res.orders.map(r=>r.total),backgroundColor:'green'}]
            }
        });

        // Thương hiệu doughnut chart (màu động)
        brandChart = new Chart(document.getElementById('brandChart'), {
            type:'doughnut',
            data:{
                labels: res.brandRevenue.map(b=>b.tenthuonghieu),
                datasets:[{
                    data: res.brandRevenue.map(b=>b.total),
                    backgroundColor: generateColors(res.brandRevenue.length)
                }]
            }
        });

        // Top 5 sản phẩm bán chạy (horizontal bar, ép scale từ 10–50)
        const values = res.topProducts.map(p => p.total);
const maxValue = Math.max(...values);

topProductsChart = new Chart(
    document.getElementById('topProductsChart'),
    {
        type: 'bar',
        data: {
            labels: res.topProducts.map(p => p.tensanpham),
            datasets: [{
                label: 'Số lượng bán',
                data: values,
                backgroundColor: 'orange'
            }]
        },
        ptions: {
    indexAxis: 'y',
    scales: {
        xAxes: [{
            ticks: {
                beginAtZero: true,
                min: 0,
                max: 50
            }
        }]
    }
}
    }
);

        // Bảng đơn hàng mới nhất
        let tbody = $('#latestOrdersTable tbody');
        tbody.empty();
        res.latestOrders.forEach(o=>{
            tbody.append(`
                <tr>
                    <td>${o.id}</td>
                    <td>${o.hoten}</td>
                    <td>${o.ngaydat}</td>
                    <td>${Number(o.tongtien).toLocaleString()} VNĐ</td>
                    <td>${o.trangthai}</td>
                </tr>
            `);
        });
        $('#latestOrdersTable').DataTable();
    });
}

// Load lần đầu
$(document).ready(function(){
    loadDashboard();

    // Khi thay đổi filter
    $('#filter').change(function(){
        $('#latestOrdersTable').DataTable().destroy();
        loadDashboard($(this).val());
    });
});
</script>
@endpush
