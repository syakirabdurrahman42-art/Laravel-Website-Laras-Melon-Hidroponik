@csrf

<div class="mb-3">
    <label for="name" class="form-label">Nama</label>
    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $item->name ?? '') }}" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="username" class="form-label">Username</label>
    <input type="text" name="username" id="username" class="form-control @error('username') is-invalid @enderror"
           value="{{ old('username', $item->username ?? '') }}" required>
    @error('username')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $item->email ?? '') }}">
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="phone" class="form-label">No. HP / Telepon</label>
    <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror"
           value="{{ old('phone', $item->phone ?? '') }}">
    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="role" class="form-label">Role</label>
    <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
        <option value="">-- Pilih Role --</option>
        @foreach ($roles ?? [] as $roleKey => $roleLabel)
            <option value="{{ $roleKey }}" @selected(old('role', $item->role ?? '') === $roleKey)>
                {{ is_string($roleLabel) ? $roleLabel : $roleKey }}
            </option>
        @endforeach
    </select>
    @error('role')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="password" class="form-label">
        Password @if(isset($item) && $item->exists) <small class="text-muted">(kosongkan jika tidak diubah)</small> @endif
    </label>
    <input type="password" name="password" id="password"
           class="form-control @error('password') is-invalid @enderror"
           {{ (isset($item) && $item->exists) ? '' : 'required' }}>
    @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

@if(isset($item) && $item->exists)
    <div class="form-check mb-3">
        <input type="checkbox" name="is_active" id="is_active" value="1" class="form-check-input"
               @checked(old('is_active', $item->is_active ?? false))>
        <label for="is_active" class="form-check-label">Aktif</label>
    </div>
@endif

<button type="submit" class="btn btn-primary">{{ $submitLabel ?? 'Simpan' }}</button>
<a href="{{ route('admin.akun.index') }}" class="btn btn-secondary">Kembali</a>