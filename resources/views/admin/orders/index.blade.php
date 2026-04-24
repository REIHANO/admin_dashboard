@extends('layouts.admin') 

@include('layouts.navigation')

@section('title', 'Pesanan Masuk')
@section('header', 'Daftar Pesanan Masuk')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Manajemen Pesanan</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pelanggan</th>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr>
                                <td>OR-{{ $order->id }}</td>
                                <td>{{ $order->name }}</td>
                                <td>{{ $order->product }}</td>
                                <td>{{ $order->quantity }}</td>
                                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td>
                                    @if($order->status == 'pending')
                                        <span class="badge badge-warning">Pending</span>
                                    @elseif($order->status == 'onprocess')
                                        <span class="badge badge-primary">Proses</span>
                                    @else($order->status == 'finished')
                                        <span class="badge badge-success">Selesai</span>
                                    @endif
                                </td>
                                <td>

                                    <form action="{{ route('orders.update', $order->id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('PUT')
                                        <div class="input-group input-group-sm">
                                            <select name="status" class="form-control" onchange="this.form.submit()">
                                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="onprocess" {{ $order->status == 'onprocess' ? 'selected' : '' }}>Proses</option>
                                                <option value="finished" {{ $order->status == 'finished' ? 'selected' : '' }}>Selesai</option>
                                            </select>
                                        </div>
                                    </form>

                                    <form action="{{ route('orders.destroy', $order->id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus pesanan ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada pesanan masuk.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                </div>
            </div>
    </div>
</div>
@endsection