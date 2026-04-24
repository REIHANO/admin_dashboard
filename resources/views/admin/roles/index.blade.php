@extends('layouts.admin')

@section('title', 'Role Management')
@section('header', 'Role Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Role</h3>
        @can('roles.create')
            <a href="{{ route('roles.create') }}" class="btn btn-primary btn-sm">Tambah Role</a>
        @endcan
    </div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Slug</th>
                    <th>Super Admin</th>
                    <th>Permission</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roles as $role)
                    <tr>
                        <td>{{ $role->name }}</td>
                        <td>{{ $role->slug }}</td>
                        <td>
                            @if($role->is_super_admin)
                                <span class="badge badge-success">Ya</span>
                            @else
                                <span class="badge badge-secondary">Tidak</span>
                            @endif
                        </td>
                        <td>
                            {{ $role->permissions->pluck('name')->join(', ') ?: '-' }}
                        </td>
                        <td>
                            @can('roles.edit')
                                <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-warning">Edit</a>
                            @endcan
                            @can('roles.destroy')
                                <form action="{{ route('roles.destroy', $role) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus role ini?')">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada role</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
