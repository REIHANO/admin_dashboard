@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold" style="color: #6c757d;">Manage Social Links</h5>
            @can('socials.create')
                <button type="button" class="btn btn-sm text-white" style="background-color: #a8dadc; border-radius: 8px;" data-toggle="modal" data-target="#addSocialModal">
                    + Add Link
                </button>
            @endcan
        </div>
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Platform</th>
                        <th>URL</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($socials as $social)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><span class="badge" style="background-color: #f1faee; color: #1d3557; padding: 8px 12px;">{{ $social->platform }}</span></td>
                        <td><small class="text-muted">{{ $social->url }}</small></td>
                        <td>
                            <div class="d-flex">
                                @can('socials.edit')
                                    <button class="btn btn-sm text-primary mr-3" data-toggle="modal" data-target="#editModal{{ $social->id }}">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                @endcan
                                @can('socials.destroy')
                                    <form action="{{ route('socials.destroy', $social->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm text-danger"><i class="fas fa-trash"></i> Delete</button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>

                    @can('socials.edit')
                    <div class="modal fade" id="editModal{{ $social->id }}" tabindex="-1" role="dialog">
                        <div class="modal-dialog">
                            <form action="{{ route('socials.update', $social->id) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-content" style="border-radius: 15px;">
                                    <div class="modal-header border-0"><h5>Edit Social Link</h5></div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label>Platform</label>
                                            <input type="text" name="platform" class="form-control" value="{{ $social->platform }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label>URL</label>
                                            <input type="url" name="url" class="form-control" value="{{ $social->url }}" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="submit" class="btn text-white" style="background-color: #457b9d;">Update</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endcan
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@can('socials.create')
<div class="modal fade" id="addSocialModal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <form action="{{ route('socials.store') }}" method="POST">
            @csrf
            <div class="modal-content" style="border-radius: 15px;">
                <div class="modal-header border-0"><h5>Add New Social Link</h5></div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Platform Name</label>
                        <input type="text" name="platform" class="form-control" placeholder="e.g. Instagram, Github" required>
                    </div>
                    <div class="form-group">
                        <label>URL</label>
                        <input type="url" name="url" class="form-control" placeholder="https://..." required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn text-white" style="background-color: #a8dadc;">Save Link</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endcan
@endsection
