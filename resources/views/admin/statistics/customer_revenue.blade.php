@extends('admin.layouts.master')

@section('title','Thống kê doanh thu theo khách hàng')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Thống kê doanh thu theo khách hàng
    </h1>

    {{-- Bộ lọc --}}
    <div class="card mb-4">
        <div class="card-body">

            <form method="GET"
                action="{{ route('admin.statistics.customer') }}"
                class="row">

                <div class="col-md-3">
                    <label>Năm</label>

                    <select name="year" class="form-control">
                        <option value="">Tất cả</option>

                        @for($i = date('Y'); $i >= 2020; $i--)
                            <option value="{{ $i }}"
                                {{ request('year') == $i ? 'selected' : '' }}>
                                {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-2 align-self-end">
                    <button type="submit" class="btn btn-primary">
                        Lọc
                    </button>
                </div>

            </form>

        </div>
    </div>

    {{-- Bảng --}}
    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Doanh thu khách hàng
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Khách hàng</th>
                            <th>Email</th>
                            <th>Số đơn</th>
                            <th>Tổng doanh thu</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($customers as $customer)

                        <tr>

                            <td>
                                {{ ($customers->currentPage()-1) * $customers->perPage() + $loop->iteration }}
                            </td>

                            <td>{{ $customer->tenkhachhang }}</td>

                            <td>{{ $customer->email }}</td>

                            <td>{{ $customer->so_don }}</td>

                            <td>
                                <strong>
                                    {{ number_format($customer->tong_doanh_thu,0,',','.') }}
                                    VNĐ
                                </strong>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center">
                                Không có dữ liệu
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
               {{ $customers->appends(request()->query())->links() }}
            </div>

        </div>

    </div>

    {{-- Biểu đồ --}}
    <div class="card shadow">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-success">
                Biểu đồ doanh thu khách hàng
            </h6>
        </div>

        <div class="card-body">

            <canvas id="customerChart"></canvas>

        </div>

    </div>

</div>

{{-- Dữ liệu cho Chart --}}
<input type="hidden"
       id="chart-labels"
       value='{{ json_encode($customers->pluck("tenkhachhang")->values()) }}'>

<input type="hidden"
       id="chart-revenues"
       value='{{ json_encode($customers->pluck("tong_doanh_thu")->values()) }}'>

@endsection


@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const labels = JSON.parse(
        document.getElementById('chart-labels').value
    );

    const revenues = JSON.parse(
        document.getElementById('chart-revenues').value
    );

    const ctx = document.getElementById('customerChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Doanh thu (VNĐ)',
                data: revenues,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,

            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

});

</script>

@endpush