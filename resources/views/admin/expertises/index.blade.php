@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold" style="color: #6c757d;">Manage Expertises</h5>
            @can('expertises.create')
                <button type="button" class="btn btn-sm text-white" style="background-color: #a8dadc; border-radius: 8px;" data-toggle="modal" data-target="#addExpertiseModal">
                    + Add Expertise
                </button>
            @endcan
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>About ID</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($expertises as $expertise)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="badge" style="background-color: #f1faee; color: #1d3557; padding: 8px 12px;">{{ $expertise->name }}</span></td>
                            <td>{{ $expertise->about_id }}</td>
                            <td>
                                <div class="d-flex">
                                    @can('expertises.edit')
                                        <button class="btn btn-sm text-primary mr-3" data-toggle="modal" data-target="#editModal{{ $expertise->id }}">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                    @endcan

                                    @can('expertises.destroy')
                                        <form action="{{ route('expertises.destroy', $expertise->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm" style="color: #e63946;"><i class="fas fa-trash"></i> Delete</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>

                        @can('expertises.edit')
                        <div class="modal fade" id="editModal{{ $expertise->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content" style="border-radius: 15px;">
                                    <form action="{{ route('expertises.update', $expertise->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header border-0">
                                            <h5 class="modal-title">Edit Expertise</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>Expertise Name</label>
                                                <input type="text" name="name" class="form-control" value="{{ $expertise->name }}" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn text-white" style="background-color: #457b9d;">Update Tool</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endcan
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@can('expertises.create')
<div class="modal fade" id="addExpertiseModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 15px;">
            <form action="{{ route('expertises.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0">
                    <h5 class="modal-title">Add New Expertise</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>About ID</label>
                        <input type="number" name="about_id" class="form-control" value="2" readonly style="background-color: #f8f9fa;">
                    </div>
                    <div class="form-group">
                        <label>Expertise Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. UI/UX, Brand Identity " required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn text-white" style="background-color: #457b9d;">Save Expertise</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endcan
@endsection
