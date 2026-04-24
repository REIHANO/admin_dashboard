@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold text-secondary">Profil & Deskripsi</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-items-center mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="pl-4">ID</th>
                                    <th>Konten Deskripsi</th>
                                    <th>Koneksi Data</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($abouts as $about)
                                <tr>
                                    <td class="pl-4"><strong>#{{ $about->id }}</strong></td>
                                    <td>
                                        <p class="text-sm mb-0">{{ Str::limit($about->description, 120) }}</p>
                                    </td>
                                    <td>
                                        <span class="badge badge-info mr-2" style="background-color: #a8dadc; color: #1d3557;">
                                            {{ $about->expertises->count() }} Expertises
                                        </span>
                                        <span class="badge badge-secondary" style="background-color: #f1faee; color: #457b9d; border: 1px solid #a8dadc;">
                                            {{ $about->tools->count() }} Tools
                                        </span>
                                    </td>
                                    <td>
                                        @can('abouts.edit')
                                            <button class="btn btn-sm text-primary" data-toggle="modal" data-target="#editAbout{{ $about->id }}">
                                                <i class="fas fa-pencil-alt"></i> Edit
                                            </button>
                                        @endcan
                                    </td>
                                </tr>

                                @can('abouts.edit')
                                <div class="modal fade" id="editAbout{{ $about->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <form action="{{ route('abouts.update', $about->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <div class="modal-content" style="border-radius: 15px;">
                                                <div class="modal-header border-0">
                                                    <h5 class="modal-title font-weight-bold">Update Section #{{ $about->id }}</h5>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label>Isi Deskripsi Portofolio</label>
                                                        <textarea name="description" class="form-control" rows="8" style="border-radius: 10px;">{{ $about->description }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0">
                                                    <button type="button" class="btn btn-link text-dark" data-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn text-white px-4" style="background-color: #457b9d; border-radius: 10px;">Simpan Perubahan</button>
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
        </div>
    </div>
</div>
@endsection
