<form action="{{ $action }}" method="POST">
    @csrf
    @if(($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="card">
        <div class="card-body">
            <div class="form-group">
                <label for="name">Nama Role</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $role->name ?? '') }}" required>
                @error('name')<small class="text-danger">{{ $message }}</small>@enderror
            </div>

            <div class="form-group form-check">
                <input type="checkbox" class="form-check-input" id="is_super_admin" name="is_super_admin" value="1" {{ old('is_super_admin', $role->is_super_admin ?? false) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_super_admin">Super Admin</label>
            </div>

            <div class="form-group">
                <label>Permissions</label>
                <div class="row">
                    @php
                        $selectedPermissionIds = collect(old('permissions', isset($role) && $role ? $role->permissions->pluck('id')->all() : []))
                            ->map(fn ($id) => (int) $id)
                            ->all();
                    @endphp
                    @foreach($permissions->groupBy('module') as $module => $items)
                        <div class="col-md-4 mb-3">
                            <div class="border rounded p-2 h-100">
                                <strong>{{ $module ?: 'General' }}</strong>
                                @foreach($items as $permission)
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->id }}" id="permission-{{ $permission->id }}" {{ in_array($permission->id, $selectedPermissionIds, true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="permission-{{ $permission->id }}">
                                            {{ $permission->name }} <small class="text-muted">({{ $permission->code }})</small>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('roles.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</form>
