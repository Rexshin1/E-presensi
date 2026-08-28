<div class="mb-3">
    <label class="form-label">Nama lengkap</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $user?->name) }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" value="{{ old('email', $user?->email) }}" required>
</div>
@if (!$isEdit)
    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" minlength="8" required>
    </div>
@endif
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Jabatan</label>
        <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan', $user?->jabatan) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Departemen</label>
        <select name="departemen" class="form-select">
            <option value="">Pilih departemen</option>
            @foreach ($departemen as $item)
                <option value="{{ $item->nama }}" @selected(old('departemen', $user?->departemen) === $item->nama)>{{ $item->nama }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="mt-3">
    <label class="form-label">No. HP</label>
    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $user?->no_hp) }}">
</div>
@if ($isEdit)
    <div class="mt-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            <option value="aktif" @selected(old('status', $user->status) === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status', $user->status) === 'nonaktif')>Nonaktif</option>
        </select>
    </div>
    <div class="mt-3">
        <label class="form-label">Password baru <span class="text-muted fw-normal">(opsional)</span></label>
        <input type="password" name="password" class="form-control" minlength="8">
    </div>
@endif
