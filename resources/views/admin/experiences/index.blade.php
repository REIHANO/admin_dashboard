@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid"><h1>Daftar Pengalaman untuk Edit</h1></div>
</div>
<section class="content">
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Posisi</th>
                        <th>Perusahaan</th>
                        <th>Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($experiences as $experience)
                    <tr>
                        <td>{{ $experience->position }}</td>
                        <td>{{ $experience->company_name }}</td>
                        <td>{{ $experience->location }}</td>
                        <td>
                            @can('experiences.edit')
                                <a href="{{ route('experiences.edit', $experience->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            @endcan
                            @can('experiences.destroy')
                                <form action="{{ route('experiences.destroy', $experience->id) }}" method="POST" style="display:inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
