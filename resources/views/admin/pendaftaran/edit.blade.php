@extends('layouts.app')

@section('content')

<div class="form-pendaftaran-wrapper">

    {{-- JUDUL --}}
    <div class="form-doc-title">
        <h2>Edit Data Peserta — {{ $peserta->nim }}</h2>
    </div>

    <form method="POST" action="{{ route('admin.pendaftaran.update', $peserta->nim) }}" class="form-apl">
        @csrf
        @method('PUT')

        {{-- BAGIAN 1: DATA PRIBADI --}}
        <div class="form-section">
            <h3>Bagian 1 : Rincian Data Pemohon Sertifikasi</h3>
            <p class="form-desc">Edit data pribadi, pendidikan, dan kontak peserta.</p>

            <h4>a. Data Pribadi</h4>

            <div class="form-row">
                <label>NIM</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="text" value="{{ $peserta->nim }}" disabled class="input-disabled">
                    <small style="color:#9ca3af;font-size:.78rem;">NIM tidak dapat diubah.</small>
                </div>
            </div>

            <div class="form-row">
                <label>Nama Lengkap</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="text" name="nama_peserta" value="{{ old('nama_peserta', $peserta->nama_peserta) }}" required>
                    @error('nama_peserta') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>Tempat / tgl. Lahir</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <div class="input-inline">
                        <input type="text" name="tempat_lahir_peserta" placeholder="Tempat lahir"
                               value="{{ old('tempat_lahir_peserta', $peserta->tempat_lahir_peserta) }}" required>
                        <input type="date" name="tanggal_lahir_peserta"
                               value="{{ old('tanggal_lahir_peserta', $peserta->tanggal_lahir_peserta) }}">
                    </div>
                    @error('tempat_lahir_peserta') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>Jenis Kelamin</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <div class="radio-group">
                        <label class="radio-label">
                            <input type="radio" name="jenis_kelamin" value="Laki-laki"
                                {{ old('jenis_kelamin', $peserta->jenis_kelamin) == 'Laki-laki' ? 'checked' : '' }}>
                            Laki-laki
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="jenis_kelamin" value="Perempuan"
                                {{ old('jenis_kelamin', $peserta->jenis_kelamin) == 'Perempuan' ? 'checked' : '' }}>
                            Perempuan
                        </label>
                    </div>
                    @error('jenis_kelamin') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>Kewarganegaraan</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="text" name="kewarganegaraan" value="{{ old('kewarganegaraan', $peserta->kewarganegaraan) }}" required>
                    @error('kewarganegaraan') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>Alamat Rumah</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <textarea name="alamat_peserta" rows="2" required>{{ old('alamat_peserta', $peserta->alamat_peserta) }}</textarea>
                    <div class="input-kodepos">
                        <label>Kode Pos :</label>
                        <input type="text" name="kode_pos" value="{{ old('kode_pos', $peserta->kode_pos) }}" maxlength="10" required>
                    </div>
                    @error('alamat_peserta') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>No. Telepon/E-mail</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <div class="input-inline">
                        <div class="input-labeled">
                            <span>Rumah :</span>
                            <input type="text" name="nomor_telepon_rumah_peserta"
                                   value="{{ old('nomor_telepon_rumah_peserta', $peserta->nomor_telepon_rumah_peserta) }}">
                        </div>
                        <div class="input-labeled">
                            <span>Kantor :</span>
                            <input type="text" name="nomor_telepon_kantor_peserta"
                                   value="{{ old('nomor_telepon_kantor_peserta', $peserta->nomor_telepon_kantor_peserta) }}">
                        </div>
                    </div>
                    <div class="input-inline" style="margin-top:8px">
                        <div class="input-labeled">
                            <span>HP :</span>
                            <input type="text" name="nomor_handphone_peserta"
                                   value="{{ old('nomor_handphone_peserta', $peserta->nomor_handphone_peserta) }}" required>
                        </div>
                        <div class="input-labeled">
                            <span>E-mail :</span>
                            <input type="email" name="email_peserta"
                                   value="{{ old('email_peserta', $peserta->email_peserta) }}" required>
                        </div>
                    </div>
                    @error('nomor_handphone_peserta') <span class="err">{{ $message }}</span> @enderror
                    @error('email_peserta') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>Kualifikasi Pendidikan</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <select name="pendidikan_peserta" required>
                        <option value="">-- Pilih --</option>
                        @foreach(['SMA/SMK','D3','S1','S2','S3'] as $pend)
                            <option value="{{ $pend }}"
                                {{ old('pendidikan_peserta', $peserta->pendidikan_peserta) == $pend ? 'selected' : '' }}>
                                {{ $pend }}
                            </option>
                        @endforeach
                    </select>
                    @error('pendidikan_peserta') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>Fakultas</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="text" name="fakultas" value="{{ old('fakultas', $peserta->fakultas) }}" required>
                    @error('fakultas') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>Prodi</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="text" name="prodi" value="{{ old('prodi', $peserta->prodi) }}" required>
                    @error('prodi') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>Semester</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="number" name="semester" min="1" max="14"
                           value="{{ old('semester', $peserta->semester) }}" required>
                    @error('semester') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>IPK</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="text" name="ipk" placeholder="Contoh: 3.8"
                           value="{{ old('ipk', $peserta->ipk) }}" required>
                    @error('ipk') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        {{-- BAGIAN 2: SKEMA --}}
        <div class="form-section">
            <h3>Bagian 2 : Skema Sertifikasi</h3>

            <div class="form-row">
                <label>Skema</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="text" name="skema" value="{{ old('skema', $peserta->skema) }}" required>
                    @error('skema') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>Skema Sertifikasi</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="text" name="skema_sertifikasi" value="{{ old('skema_sertifikasi', $peserta->skema_sertifikasi) }}" required>
                    @error('skema_sertifikasi') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        {{-- TOMBOL --}}
        <div class="form-actions">
            <a href="{{ route('admin.pendaftaran.index') }}" class="btn-batal">← Kembali</a>
            <button type="submit" class="btn-submit-form">Simpan Perubahan</button>
        </div>

    </form>

</div>

<style>
.input-disabled {
    background: #f3f4f6;
    color: #9ca3af;
    cursor: not-allowed;
    border: 1px solid #e5e7eb;
    padding: 8px 12px;
    border-radius: 6px;
    width: 100%;
}
</style>

@endsection