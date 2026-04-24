<form action="{{ $action }}" method="POST">
    @csrf
    @if(($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="card avoid-break">
        <div class="card-body">
            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name ?? '') }}" required>
                @error('name')<small class="text-danger">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" required>
                @error('email')<small class="text-danger">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="password">Password {{ isset($user) && $user ? '(opsional saat edit)' : '' }}</label>
                <input type="password" name="password" id="password" class="form-control" {{ isset($user) && $user ? '' : 'required' }}>
                @error('password')<small class="text-danger">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label>Role</label>
                <div class="row">
                    @php
                        $selectedRoleIds = collect(old('roles', isset($user) && $user ? $user->roles->pluck('id')->all() : []))
                            ->map(fn ($id) => (int) $id)
                            ->all();
                    @endphp
                    @foreach($roles as $role)
                        <div class="col-md-4 mb-2">
                            <div class="form-check avoid-break">
                                <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->id }}" id="role-{{ $role->id }}" {{ in_array($role->id, $selectedRoleIds, true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="role-{{ $role->id }}">
                                    {{ $role->name }}
                                    @if($role->is_super_admin)
                                        <span class="badge badge-success ml-1">Super</span>
                                    @endif
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</form>
