@php
    $staff = $staff ?? null;
    $sedangEdit = (bool) $staff;
@endphp

@csrf

<div class="grup-input">
    <label for="name">Nama Lengkap</label>
    <input type="text" id="name" name="name" class="input"
           value="{{ old('name', $staff->name ?? '') }}" required>
    @error('name')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="grup-input">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" class="input"
           value="{{ old('email', $staff->email ?? '') }}" required>
    @error('email')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="grup-input">
    <label for="role">Peran</label>
    <select id="role" name="role" class="input" required>
        <option value="courier"
            {{ old('role', $staff->role ?? 'courier') === 'courier' ? 'selected' : '' }}>
            Kurir
        </option>
        <option value="admin"
            {{ old('role', $staff->role ?? 'courier') === 'admin' ? 'selected' : '' }}>
            Admin
        </option>
    </select>
    @error('role')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="grup-input">
    <label for="password">
        Password {{ $sedangEdit ? '(kosongkan jika tidak ingin mengubah)' : '' }}
    </label>
    <input type="password" id="password" name="password" class="input"
           placeholder="Minimal 8 karakter" {{ $sedangEdit ? '' : 'required' }}>
    @error('password')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="grup-input">
    <label for="password_confirmation">Konfirmasi Password</label>
    <input type="password" id="password_confirmation" name="password_confirmation"
           class="input" placeholder="Ulangi password" {{ $sedangEdit ? '' : 'required' }}>
</div>