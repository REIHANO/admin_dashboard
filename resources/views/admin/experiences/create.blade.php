@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0">Tambah Pengalaman</h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Pengalaman Baru</h3>
            </div>
            <form action="{{ route('experiences.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>Posisi / Jabatan</label>
                        <input type="text" name="position" class="form-control" placeholder="Contoh: Web Developer Intern" required>
                    </div>
                    <div class="row">
                        {{-- Nama Perusahaan --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Perusahaan / Instansi</label>
                                <input type="text" name="company_name" class="form-control" placeholder="Contoh: VexaGame" required>
                            </div>
                        </div>
                        {{-- Lokasi --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Lokasi</label>
                                <input type="text" name="location" class="form-control" placeholder="Contoh: Ponorogo, East Java" required>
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
                                <input type="number" name="end_year" class="form-control" placeholder="Contoh: 2026">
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
                        <textarea name="description" class="form-control" rows="4" placeholder="Jelaskan apa saja yang kamu lakukan..."></textarea>
                    </div>
                </div>

                <div class="card-footer">
                    <a href="{{ route('experiences.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan ke Portofolio</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection