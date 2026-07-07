@extends('layouts.app')

@section('content')

<div class="form-pendaftaran-wrapper">

    {{-- JUDUL DOKUMEN --}}
    <div class="form-doc-title">
        <h2>FR.APL.01. PERMOHONAN SERTIFIKASI KOMPETENSI</h2>
    </div>

    <form method="POST" action="{{ route('form_pendaftaran_store') }}" class="form-apl">
        @csrf
        <input type="hidden" name="skema" value="{{ $skema }}">

        {{-- SKEMA DIPILIH --}}
        <div class="form-section-info">
            <p>Skema yang dipilih: <strong>{{ $skema }}</strong></p>
        </div>

        {{-- BAGIAN 1 --}}
        <div class="form-section">
            <h3>Bagian 1 : Rincian Data Pemohon Sertifikasi</h3>
            <p class="form-desc">Pada bagian ini, cantumkan data pribadi, data pendidikan formal serta data pekerjaan anda pada saat ini.</p>

            {{-- DATA PRIBADI --}}
            <h4>a. Data Pribadi</h4>

            <div class="form-row">
                <label>Nama Lengkap</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="text" name="nama_peserta" value="{{ old('nama_peserta', auth()->user()->name ?? '') }}" readonly required>
                    @error('nama_peserta') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>NIM</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="text" name="nim" value="{{ old('nim') }}" required>
                    @error('nim') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>Tempat / tgl. Lahir</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <div class="input-inline">
                        <input type="text" name="tempat_lahir_peserta" placeholder="Tempat lahir" value="{{ old('tempat_lahir_peserta') }}" required>
                        <input type="date" name="tanggal_lahir_peserta" value="{{ old('tanggal_lahir_peserta') }}" required>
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
                            <input type="radio" name="jenis_kelamin" value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'checked' : '' }} required>
                            Laki-laki
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="jenis_kelamin" value="Perempuan" {{ old('jenis_kelamin') == 'Wanita' ? 'checked' : '' }}>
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
                    <input type="text" name="kewarganegaraan" value="{{ old('kewarganegaraan', 'Indonesia') }}" required>
                    @error('kewarganegaraan') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>Alamat Rumah</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <textarea name="alamat_peserta" rows="2" required>{{ old('alamat') }}</textarea>
                    <div class="input-kodepos">
                        <label>Kode Pos :</label>
                        <input type="text" name="kode_pos" value="{{ old('kode_pos') }}" maxlength="10" required>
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
                            <input type="text" name="nomor_telepon_rumah_peserta" value="{{ old('nomor_telepon_rumah_peserta') }}">
                        </div>
                        <div class="input-labeled">
                            <span>Kantor :</span>
                            <input type="text" name="nomor_telepon_kantor_peserta" value="{{ old('nomor_telepon_kantor_peserta') }}">
                        </div>
                    </div>
                    <div class="input-inline" style="margin-top:8px">
                        <div class="input-labeled">
                            <span>HP :</span>
                            <input type="text" name="nomor_handphone_peserta" value="{{ old('nomor_handphone_peserta') }}" required>
                        </div>
                        <div class="input-labeled">
                            <span>E-mail :</span>
                            <input type="email" name="email_peserta" 
                                value="{{ Auth::user()->email }}" 
                                readonly
                                style="background:#f5f5f5; color:#555; cursor:not-allowed;">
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
                        <option value="SMA/SMK" {{ old('pendidikan_peserta') == 'SMA/SMK' ? 'selected' : '' }}>SMA/SMK</option>
                        <option value="D3" {{ old('pendidikan_peserta') == 'D3' ? 'selected' : '' }}>D3</option>
                        <option value="S1" {{ old('pendidikan_peserta') == 'S1' ? 'selected' : '' }}>S1</option>
                        <option value="S2" {{ old('pendidikan_peserta') == 'S2' ? 'selected' : '' }}>S2</option>
                        <option value="S3" {{ old('pendidikan_peserta') == 'S3' ? 'selected' : '' }}>S3</option>
                    </select>
                    @error('pendidikan_peserta') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>Skema Sertifikasi</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <select name="skema_sertifikasi" required>
                        <option value="">-- Pilih --</option>
                        @if($skema == 'Akuntansi')
                        <option value="Teknisi Akuntansi Muda" {{ old('skema_sertifikasi') == 'Teknisi Akuntansi Muda' ? 'selected' : '' }}>Teknisi Akuntansi Muda</option>
                        <option value="Teknisi Akuntansi Madya" {{ old('skema_sertifikasi') == 'Teknisi Akuntansi Madya' ? 'selected' : '' }}>Teknisi Akuntansi Madya</option>
                        <option value="Teknisi Akuntansi Ahli" {{ old('skema_sertifikasi') == 'S1' ? 'Teknisi Akuntansi Ahli' : '' }}>Teknisi Akuntansi Ahli</option>
                        
                        @elseif($skema == 'Bahasa Inggris')
                        <option value="Executive" {{ old('skema_sertifikasi') == 'Executive' ? 'selected' : '' }}>Executive</option>
                        <option value="Administrative Assistant" {{ old('skema_sertifikasi') == 'Administrative Assistant' ? 'selected' : '' }}>Administrative Assistant</option>

                        @elseif($skema == 'Multimedia')
                            <option value="Fotografer Muda" {{ old('skema_sertifikasi') == 'Fotografer Muda' ? 'selected' : '' }}>Fotografer Muda</option>

                        @elseif($skema == 'Manajemen')
                            <option value="Tenaga Pemasar Manajerial" {{ old('skema_sertifikasi') == 'Tenaga Pemasar Manajerial' ? 'selected' : '' }}>Tenaga Pemasar Manajerial</option>
                            <option value="Certified Liaison Officer Specialist" {{ old('skema_sertifikasi') == 'Certified Liaison Officer Specialist' ? 'selected' : '' }}>Certified Liaison Officer Specialist</option>
                            <option value="Kewirausahaan Industri" {{ old('skema_sertifikasi') == 'Kewirausahaan Industri' ? 'selected' : '' }}>Kewirausahaan Industri</option>
                            <option value="Tenaga Pengadaan Barang / Jasa" {{ old('skema_sertifikasi') == 'Tenaga Pengadaan Barang / Jasa' ? 'selected' : '' }}>Tenaga Pengadaan Barang / Jasa</option>
                            <option value="Tenaga Ahli MSDM" {{ old('skema_sertifikasi') == 'Tenaga Ahli MSDM' ? 'selected' : '' }}>Tenaga Ahli MSDM</option>
                            <option value="Wealth Management" {{ old('skema_sertifikasi') == 'Wealth Management' ? 'selected' : '' }}>Wealth Management</option>
                            <option value="Teknisi Bidang Ekspor Impor" {{ old('skema_sertifikasi') == 'Teknisi Bidang Ekspor Impor' ? 'selected' : '' }}>Teknisi Bidang Ekspor Impor</option>

                        @elseif($skema == 'Teknik Informatika / Sistem Informasi')
                            <option value="Junior Web Programmer" {{ old('skema_sertifikasi') == 'Junior Web Programmer' ? 'selected' : '' }}>Junior Web Programmer</option>
                            <option value="Junior Mobile Programmer" {{ old('skema_sertifikasi') == 'Junir Mobile Programmer' ? 'selected' : '' }}>Junior Mobile Programmer</option>
                            <option value="Enterprise Architecture Design" {{ old('skema_sertifikasi') == 'Enterprise Architecture Design' ? 'selected' : '' }}>Enterprise Architecture Design</option>
                            <option value="Database Administrator" {{ old('skema_sertifikasi') == 'Database Administrator' ? 'selected' : '' }}>Database Administrator</option>
                            <option value="Data Warehouse Director" {{ old('skema_sertifikasi') == 'Data Warehouse Director' ? 'selected' : '' }}>Data Warehouse Director</option>
                            <option value="Big Data Scientist" {{ old('skema_sertifikasi') == 'Big Data Scientist' ? 'selected' : '' }}>Big Data Scientist</option>
                        @endif
                    </select>

                    @error('skema_sertifikasi') <span class="err">{{ $message }}</span> @enderror

                </div>
            </div>

            <div class="form-row">
                <label>Fakultas</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    {{-- Hidden untuk dikirim ke server --}}
                    <input type="hidden" name="fakultas" value="{{ $fakultas }}">
                    {{-- Display readonly --}}
                    <input type="text" value="{{ $fakultas }}"
                        readonly
                        style="background:#f5f5f5; color:#666; cursor:not-allowed;">
                </div>
            </div>

            <div class="form-row">
                <label>Prodi</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <select name="prodi" required>
                        <option value="">-- Pilih --</option>
                        @foreach($prodiList as $p)
                            <option value="{{ $p }}" {{ old('prodi') == $p ? 'selected' : '' }}>
                                {{ $p }}
                            </option>
                        @endforeach
                    </select>
                    @error('prodi') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>Semester</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="text" name="semester" value="{{ old('semester') }}" required>
                    @error('semester') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label>IPK</label>
                <span class="colon">:</span>
                <div class="form-input-wrap">
                    <input type="text" name="ipk" placeholder="Contoh: 3.8" value="{{ old('ipk') }}" required>
                    @error('ipk') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>


        </div>
        {{-- END BAGIAN 1 --}}

        {{-- TOMBOL --}}
        <div class="form-actions">
            <a href="/pendaftaran" class="btn-batal">← Kembali</a>
            <button type="submit" class="btn-submit-form">Kirim Pendaftaran</button>
        </div>

    </form>

</div>

@endsection