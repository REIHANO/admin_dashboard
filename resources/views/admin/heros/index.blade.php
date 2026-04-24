@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold text-secondary">Manage Hero Section</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-items-center mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="pl-4">Preview Image</th>
                                    <th>Content Info</th>
                                    <th>Call to Action</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($heros as $hero)
                                <tr>
                                    <td class="pl-4">
                                        <img src="{{ asset($hero->image_url) }}" alt="Hero Image" class="img-thumbnail" style="width: 100px; border-radius: 10px;">
                                    </td>
                                    <td>
                                        <span class="badge text-white mb-1" style="background-color: #a8dadc;">{{ $hero->badge }}</span>
                                        <h6 class="mb-0 font-weight-bold">{{ $hero->headline }}</h6>
                                        <small class="text-muted">{{ Str::limit($hero->subheadline, 50) }}</small>
                                    </td>
                                    <td>
                                        <div class="text-sm">
                                            <strong>Text:</strong> {{ $hero->cta_text }} <br>
                                            <strong>Link:</strong> <code class="text-info">{{ $hero->cta_link }}</code>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        @can('heros.edit')
                                            <button class="btn btn-sm text-primary" data-toggle="modal" data-target="#editHero{{ $hero->id }}">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                        @endcan
                                    </td>
                                </tr>

                                @can('heros.edit')
                                <div class="modal fade" id="editHero{{ $hero->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <form action="{{ route('heros.update', $hero->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <div class="modal-content" style="border-radius: 15px;">
                                                <div class="modal-header border-0">
                                                    <h5 class="modal-title font-weight-bold">Update Hero Content</h5>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-6 form-group">
                                                            <label>Badge Text</label>
                                                            <input type="text" name="badge" class="form-control" value="{{ $hero->badge }}" required>
                                                        </div>
                                                        <div class="col-md-6 form-group">
                                                        <label>Upload New Hero Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                    <div class="mt-2">
                        <small>Current path: <code>{{ $hero->image_url }}</code></small>
                    </div>
                </div>
            </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Headline</label>
                                                        <input type="text" name="headline" class="form-control" value="{{ $hero->headline }}" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Subheadline</label>
                                                        <textarea name="subheadline" class="form-control" rows="3" required>{{ $hero->subheadline }}</textarea>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6 form-group">
                                                            <label>CTA Button Text</label>
                                                            <input type="text" name="cta_text" class="form-control" value="{{ $hero->cta_text }}" required>
                                                        </div>
                                                        <div class="col-md-6 form-group">
                                                            <label>CTA Link (e.g. #projects)</label>
                                                            <input type="text" name="cta_link" class="form-control" value="{{ $hero->cta_link }}" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0">
                                                    <button type="button" class="btn btn-link text-secondary" data-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn text-white px-4" style="background-color: #457b9d; border-radius: 10px;">Update Hero</button>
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
