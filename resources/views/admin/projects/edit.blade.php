@extends ('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header"><h3>Edit Proyek: {{ $project->title }}</h3></div>
    <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') <div class="card-body">
            <div class="form-group">
                <label>Judul Proyek</label>
                <input type="text" name="title" class="form-control" value="{{ $project->title }}">
            </div>
             <div class="form-group">
                <label>Kategori Proyek</label>
                <input type="text" name="category" class="form-control" value="{{ $project->category }}">
            </div>
             <div class="form-group">
                <label>Tahun Proyek</label>
                <input type="number" name="year" class="form-control" value="{{ $project->year }}">
            </div>
             <div class="form-group">
                <label>Deskripsi Proyek</label>
                <textarea name="description" class="form-control">{{ $project->description }}</textarea>
            </div>
            <div class="form-group">
                <label>Foto Saat Ini</label><br>
                <img src="{{ asset('images/projects/'.$project->image_url) }}" width="100">
                <input type="file" name="image" class="form-control mt-2">
            </div>
            </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-success">Update Data</button>
        </div>
    </form>
</div>
@endsection