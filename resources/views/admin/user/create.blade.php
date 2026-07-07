@extends('layouts.app_admin')

@section('content')

<div class="form-pendaftaran-wrapper">

    <div class="form-doc-title">
        <h2>Tambah User Baru</h2>
    </div>

    <form method="POST" action="{{ route('admin.user.store') }}" class="form-apl">
        @csrf

        <div class="form-section">
            <h3>Data Akun</h3>

            <div class="form-row">
                <label>Nama Lengkap</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="text" name="name" value="{{ old('name') }}" required>
                    @error('name') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>Email</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="email" name="email" value="{{ old('email') }}" required>
                    @error('email') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>Role</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <select name="role" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin"   {{ old('role') == 'admin'   ? 'selected' : '' }}>Admin</option>
                        <option value="peserta" {{ old('role') == 'peserta' ? 'selected' : '' }}>Peserta</option>
                        <option value="asesor"  {{ old('role') == 'asesor'  ? 'selected' : '' }}>Asesor</option>
                    </select>
                    @error('role') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>Password</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="password" name="password" required minlength="6">
                    @error('password') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>Konfirmasi Password</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="password" name="password_confirmation" required minlength="6">
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.user.index') }}" class="btn-batal">← Kembali</a>
            <button type="submit" class="btn-submit-form">Simpan User</button>
        </div>

    </form>
</div>

@endsection