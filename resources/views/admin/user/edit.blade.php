@extends('layouts.app')

@section('content')

<div class="form-pendaftaran-wrapper">

    <div class="form-doc-title">
        <h2>Edit User — {{ $user->name }}</h2>
    </div>

    <form method="POST" action="{{ route('admin.user.update', $user->id) }}" class="form-apl">
        @csrf
        @method('PUT')

        <div class="form-section">
            <h3>Data Akun</h3>

            <div class="form-row">
                <label>Nama Lengkap</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                    @error('name') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>Email</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>Role</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <select name="role" required>
                        <option value="admin"   {{ old('role', $user->role) == 'admin'   ? 'selected' : '' }}>Admin</option>
                        <option value="peserta" {{ old('role', $user->role) == 'peserta' ? 'selected' : '' }}>Peserta</option>
                        <option value="asesor"  {{ old('role', $user->role) == 'asesor'  ? 'selected' : '' }}>Asesor</option>
                    </select>
                    @error('role') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        {{-- GANTI PASSWORD (opsional) --}}
        <div class="form-section">
            <h3>Ganti Password <span style="font-weight:400;font-size:.85rem;color:#9ca3af;">(kosongkan jika tidak ingin mengubah)</span></h3>

            <div class="form-row">
                <label>Password Baru</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="password" name="password" minlength="8">
                    @error('password') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>Konfirmasi Password</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="password" name="password_confirmation" minlength="8">
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.user.index') }}" class="btn-batal">← Kembali</a>
            <button type="submit" class="btn-submit-form">Simpan Perubahan</button>
        </div>

    </form>
</div>

@endsection