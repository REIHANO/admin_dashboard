<form action="{{ $action }}" method="POST">
    @csrf
    @if(($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="card">
        <div class="card-body">
            <div class="form-group">
                <label for="code">Permission Code</label>
                <input type="text" name="code" id="code" class="form-control" value="{{ old('code', $permission->code ?? '') }}" required>
                @error('code')<small class="text-danger">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="name">Nama Permission</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $permission->name ?? '') }}" required>
                @error('name')<small class="text-danger">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="module">Module</label>
                <input type="text" name="module" id="module" class="form-control" value="{{ old('module', $permission->module ?? '') }}">
                @error('module')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
        </div>
        <div class="card-footer">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('permissions.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</form>
