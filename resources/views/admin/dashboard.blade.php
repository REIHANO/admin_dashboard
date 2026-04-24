@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
<div class="row">
    @foreach ($contentStats as $stat)
        <div class="col-lg-3 col-6">
            <div class="small-box {{ $stat['color'] }}">
                <div class="inner">
                    <h3>{{ $stat['value'] }}</h3>
                    <p>{{ $stat['label'] }}</p>
                </div>
                <div class="icon">
                    <i class="{{ $stat['icon'] }}"></i>
                </div>
                <a href="{{ $stat['link'] }}" class="small-box-footer">
                    Detail <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    @endforeach
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Statistik Konten</h3>
            </div>
            <div class="card-body">
                <canvas id="content-chart-canvas" height="140"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Ringkasan</h3>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h2 class="mb-0">{{ $totalContent }}</h2>
                    <p class="text-muted mb-0">Total semua konten yang dikelola</p>
                </div>

                <ul class="list-unstyled mb-0">
                    <li class="d-flex justify-content-between py-1">
                        <span>Modul konten</span>
                        <strong>{{ count($contentStats) }}</strong>
                    </li>
                    <li class="d-flex justify-content-between py-1">
                        <span>Project ditampilkan</span>
                        <strong>{{ $recentProjects->count() }}</strong>
                    </li>
                    <li class="d-flex justify-content-between py-1">
                        <span>Total konten</span>
                        <strong>{{ $totalContent }}</strong>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Project Terbaru</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Tahun</th>
                            <th>Dibuat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentProjects as $project)
                            <tr>
                                <td>{{ $project->id }}</td>
                                <td>{{ $project->title ?? '-' }}</td>
                                <td>{{ $project->category ?? '-' }}</td>
                                <td>{{ $project->year ?? '-' }}</td>
                                <td>{{ optional($project->created_at)->format('d/m/Y') ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada project</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('adminlte/plugins/chart.js/Chart.min.js') }}"></script>
<script>
    const contentCtx = document.getElementById('content-chart-canvas').getContext('2d')
    new Chart(contentCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                data: {!! json_encode($chartData) !!},
                backgroundColor: [
                    '#17a2b8',
                    '#6c757d',
                    '#007bff',
                    '#28a745',
                    '#ffc107',
                    '#dc3545',
                    '#343a40',
                    '#20c997'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    })
</script>
@endpush
