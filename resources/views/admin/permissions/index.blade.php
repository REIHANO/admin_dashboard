@extends('layouts.admin')

@section('title', 'Permission Management')
@section('header', 'Permission Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Permission</h3>
        @can('permissions.create')
            <a href="{{ route('permissions.create') }}" class="btn btn-primary btn-sm">Tambah Permission</a>
        @endcan
    </div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Nama</th>
                    <th>Module</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($permissions as $permission)
                    <tr>
                        <td><code>{{ $permission->code }}</code></td>
                        <td>{{ $permission->name }}</td>
                        <td>{{ $permission->module ?? '-' }}</td>
                        <td>
                            @can('permissions.edit')
                                <a href="{{ route('permissions.edit', $permission) }}" class="btn btn-sm btn-warning">Edit</a>
                            @endcan
                            @can('permissions.destroy')
                                <form action="{{ route('permissions.destroy', $permission) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus permission ini?')">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada permission</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
