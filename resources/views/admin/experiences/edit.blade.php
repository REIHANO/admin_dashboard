@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0">Edit Pengalaman</h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Pengalaman Baru</h3>
            </div>
           <form action="{{ route('experiences.update', $experience->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                 @method('PUT') <div class="card-body">
                    <div class="form-group">
                        <label>Posisi / Jabatan</label>
                        <input type="text" name="position" class="form-control" value="{{ $experience->position }}">
                    </div>
                    <div class="row">
                        {{-- Nama Perusahaan --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Perusahaan / Instansi</label>
                                <input type="text" name="company_name" class="form-control" value="{{ $experience->company_name }}">
                            </div>
                        </div>
                        {{-- Lokasi --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Lokasi</label>
                                <input type="text" name="location" class="form-control" value="{{ $experience->location }}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        {{-- Tahun Mulai --}}
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tahun Mulai</label>
                                <input type="number" name="start_year" class="form-control" value="{{ date('Y') }}" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tahun Selesai (Kosongkan jika masih aktif)</label>
                                <input type="number" name="end_year" class="form-control" value="{{ $experience->end_year }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group" style="margin-top: 35px;">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="is_current" name="is_current" value="1">
                                    <label for="is_current" class="custom-control-label">Masih bekerja di sini</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi Tugas / Pekerjaan</label>
                        <textarea name="description" class="form-control" rows="4" >{{ $experience->description }}</textarea>
                    </div>
                </div>

                <div class="card-footer">
                    <a href="{{ route('experiences.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-warning">Simpan ke Portofolio</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection