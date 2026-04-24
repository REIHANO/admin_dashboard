@extends('layouts.admin')


@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold" style="color: #6c757d;">Manage Tools</h5>
            @can('tools.create')
                <button type="button" class="btn btn-sm text-white" style="background-color: #a8dadc; border-radius: 8px;" data-toggle="modal" data-target="#addToolModal">
                    + Add Tool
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
                        @foreach($tools as $tool)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="badge" style="background-color: #f1faee; color: #1d3557; padding: 8px 12px;">{{ $tool->name }}</span></td>
                            <td>{{ $tool->about_id }}</td>
                            <td>
                                <div class="d-flex">
                                    @can('tools.edit')
                                        <button class="btn btn-sm text-primary mr-3" data-toggle="modal" data-target="#editModal{{ $tool->id }}">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                    @endcan

                                    @can('tools.destroy')
                                        <form action="{{ route('tools.destroy', $tool->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm" style="color: #e63946;"><i class="fas fa-trash"></i> Delete</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>

                        @can('tools.edit')
                        <div class="modal fade" id="editModal{{ $tool->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content" style="border-radius: 15px;">
                                    <form action="{{ route('tools.update', $tool->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header border-0">
                                            <h5 class="modal-title">Edit Tool</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>Tool Name</label>
                                                <input type="text" name="name" class="form-control" value="{{ $tool->name }}" required>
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

@can('tools.create')
<div class="modal fade" id="addToolModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 15px;">
            <form action="{{ route('tools.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0">
                    <h5 class="modal-title">Add New Tool</h5>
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
                        <label>Tool Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Figma, Laravel" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn text-white" style="background-color: #457b9d;">Save Tool</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endcan
@endsection
