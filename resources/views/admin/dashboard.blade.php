@extends('layouts.admin') 
@section('content')


<div class="row">
    <div class="col-lg-4 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalOrders }}</h3> 
                <p>Total Pesanan</p>
            </div>
            <div class="icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <a href="/admin/orders" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i>
</a>
        </div>
    </div>

    <div class="col-lg-4 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $pendingOrders }}</h3> 
                <p>Perlu Diproses</p>
            </div>
            <div class="icon">
                <i class="fas fa-clock"></i>
            </div>
           <a href="/admin/orders" class="small-box-footer"> Detail <i class="fas fa-arrow-circle-right"></i>
</a>
        </div>
    </div>

    <div class="col-lg-4 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $completedOrders }}</h3> 
                <p>Pesanan Selesai</p>
            </div>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <a href="/admin/orders" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i>
</a>
        </div>
    </div>
</div>

<div class="col-lg-4 col-6">
    <div class="small-box bg-danger">
        <div class="inner">
            <h3>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            <p>Total Pendapatan</p>
        </div>
        <div class="icon">
            <i class="fas fa-money-bill-wave"></i>
        </div>
       <a href="/admin/orders" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i>
</a>
    </div>
</div>



<div class="row">

    <div class="col-lg-8">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">Grafik Pendapatan</h3>

            </div>

            <div class="card-body">

                <canvas id="revenue-chart-canvas" height="120"></canvas>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">Status Pesanan</h3>

            </div>

            <div class="card-body">

                <canvas id="order-status-canvas" height="120"></canvas>

            </div>

        </div>

    </div>

</div>



<div class="row">

    <div class="col-12">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">Pesanan Terbaru</h3>

            </div>

            <div class="card-body p-0">

                <table class="table table-striped">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Pelanggan</th>

                            <th>Total</th>

                            <th>Status</th>

                            <th>Tanggal</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($recentOrders as $order)

                        <tr>

                            <td>{{ $order->id }}</td>

                            <td>{{ $order->name ?? '-' }}</td>

                            <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>

                            <td>

                                @if($order->status == 'finished')

                                    <span class="badge badge-success">Selesai</span>

                                @elseif($order->status == 'pending')

                                    <span class="badge badge-warning">Pending</span>

                                @else

                                    <span class="badge badge-secondary">{{ $order->status }}</span>

                                @endif

                            </td>

                            <td>{{ $order->created_at->format('d/m/Y') }}</td>

                        </tr>

                        @empty

                        <tr><td colspan="5" class="text-center">Belum ada pesanan</td></tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


@push('scripts')
<script src="{{ asset('adminlte/plugins/chart.js/Chart.min.js') }}"></script>
<script>
var revenueCtx = document.getElementById('revenue-chart-canvas').getContext('2d')
new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($chartLabels) !!},
        datasets: [{
            label: 'Pendapatan',
            data: {!! json_encode($chartData) !!},
            backgroundColor: 'rgba(60,141,188,0.2)',
            borderColor: 'rgba(60,141,188,1)',
            borderWidth: 2,
            pointRadius: 4,
            fill: true
        }]
    },
    options: { responsive: true, maintainAspectRatio: false }
})

var statusCtx = document.getElementById('order-status-canvas').getContext('2d')
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'Selesai'],
        datasets: [{
            data: [{{ $pendingOrders }}, {{ $completedOrders }}],
            backgroundColor: ['#f39c12', '#00a65a']
        }]
    },
    options: { responsive: true, maintainAspectRatio: false }
})

</script>


@endpush

@endsection