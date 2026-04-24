@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold" style="color: #6c757d;">Manage Contacts</h5>
            @can('contacts.create')
                <button type="button" class="btn btn-sm text-white" style="background-color: #a8dadc; border-radius: 8px;" data-toggle="modal" data-target="#addContactModal">
                    + Add Email
                </button>
            @endcan
        </div>
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contacts as $contact)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><span class="badge" style="background-color: #f1faee; color: #1d3557; padding: 8px 12px;">{{ $contact->email }}</span></td>
                        <td>
                            <div class="d-flex">
                                @can('contacts.edit')
                                    <button class="btn btn-sm text-primary mr-3" data-toggle="modal" data-target="#editModal{{ $contact->id }}">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                @endcan
                                @can('contacts.destroy')
                                    <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm text-danger"><i class="fas fa-trash"></i> Delete</button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>

                    @can('contacts.edit')
                    <div class="modal fade" id="editModal{{ $contact->id }}" tabindex="-1" role="dialog">
                        <div class="modal-dialog">
                            <form action="{{ route('contacts.update', $contact->id) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-content" style="border-radius: 15px;">
                                    <div class="modal-header border-0"><h5>Edit Contact</h5></div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label>Email Address</label>
                                            <input type="email" name="email" class="form-control" value="{{ $contact->email }}" required>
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

@can('contacts.create')
<div class="modal fade" id="addContactModal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <form action="{{ route('contacts.store') }}" method="POST">
            @csrf
            <div class="modal-content" style="border-radius: 15px;">
                <div class="modal-header border-0"><h5>Add New Contact</h5></div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="example@mail.com" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn text-white" style="background-color: #a8dadc;">Save Contact</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endcan
@endsection
