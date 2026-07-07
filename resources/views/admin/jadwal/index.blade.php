@extends('layouts.app_admin')

@section('content')

<div class="container-admin">

    <h2 class="page-title">Manajemen Jadwal Uji</h2>
    <p class="page-subtitle">Atur jadwal pelaksanaan uji kompetensi peserta.</p>

    <div class="card-box">

    {{-- NOTIF --}}
    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    {{-- FORM INPUT --}}
    <form method="POST" action="{{ route('admin.jadwal.store') }}" class="form-grid">
    @csrf

    <!-- Baris 1 -->
    <div class="form-group">
        <label>Tanggal Ujian</label>
        <input type="date" name="tanggal" required>
    </div>

    <div class="form-row-inline">
    
        <div class="form-group half">
            <label>Waktu Mulai</label>
            <input type="time" name="waktu_mulai" required>
        </div>

        <div class="form-group half">
            <label>Waktu Selesai</label>
            <input type="time" name="waktu_selesai" required>
        </div>

    </div>

    <!-- Baris 2-->
    <div class="row-3-wrapper">
        <div class="row-3">

            <div class="form-group">
                <label>Lokasi Ujian</label>
                <select name="lokasi" required>
                    <option value="">-- Pilih --</option>
                    <option value="TUK Sewaktu">TUK Sewaktu</option>
                    <option value="TUK Mandiri">TUK Mandiri</option>
                </select>
            </div>

            <div class="form-group">
                <label>Skema Sertifikasi</label>

                <select name="  skema" required>
                    <option value="">-- Pilih Skema Sertifikasi --</option>

                    <optgroup label="Teknik Informatika / Sistem Informasi">
                        <option value="Junior Web Programmer">Junior Web Programmer</option>
                        <option value="Junior Mobile Programmer">Junior Mobile Programmer</option>
                        <option value="Enterprise Architecture Designer">Enterprise Architecture Designer</option>
                        <option value="Database Administrator">Database Administrator</option>
                        <option value="Data Warehouse Director">Data Warehouse Director</option>
                        <option value="Big Data Scientist">Big Data Scientist</option>
                    </optgroup>

                    <optgroup label="Akuntansi">
                        <option value="Teknisi Akuntansi Muda">Teknisi Akuntansi Muda</option>
                        <option value="Teknisi Akuntansi Madya">Teknisi Akuntansi Madya</option>
                        <option value="Teknisi Akuntansi Ahli">Teknisi Akuntansi Ahli</option>
                    </optgroup>

                    <optgroup label="Manajemen">
                        <option value="Tenaga Pemasar Manajerial">Tenaga Pemasar Manajerial</option>
                        <option value="Certified Liaison Officer Specialist">Certified Liaison Officer Specialist</option>
                        <option value="Kewirausahaan Industri">Kewirausahaan Industri</option>
                        <option value="Tenaga Pengadaan Barang / Jasa">Tenaga Pengadaan Barang / Jasa</option>
                        <option value="Tenaga Ahli MSDM">Tenaga Ahli MSDM</option>
                        <option value="Wealth Management">Wealth Management</option>
                        <option value="Teknisi Bidang Ekspor Impor">Teknisi Bidang Ekspor Impor</option>
                    </optgroup>

                    <optgroup label="Bahasa">
                        <option value="Executive">Executive</option>
                        <option value="Administrative Assistant">Administrative Assistant</option>
                    </optgroup>

                    <optgroup label="Multimedia">
                        <option value="Fotografer Muda">Fotografer Muda</option>
                    </optgroup>
                </select>
            </div>

            <div class="form-group">
                <label>Asesor</label>

                <select name="asesor" required>
                    <option value="">-- Pilih Asesor --</option>

                    @foreach($asesor as $item)
                        <option value="{{ $item->name }}">
                            {{ $item->name }}
                        </option>
                    @endforeach

                </select>
            </div>
        </div>
    </div>

    <div class="form-group full">
        <button type="submit" class="btn-primary">Simpan Jadwal</button>
    </div>

</form>


    {{-- TABEL DATA --}}
    <h2 class="mt-4">Daftar Jadwal</h2>

    <table class="table-jadwal">
        <thead>
            <tr>
                <th style="width: 18%">Id Jadwal</th>
                <th style="width: 20%">Skema Sertifikasi</th>
                <th style="width: 15%">Tanggal Ujian</th>
                <th style="width: 15%">Waktu Mulai</th>
                <th style="width: 15%">Waktu Selesai</th>
                <th style="width: 20%">Lokasi Ujian</th>
                <th style="width: 20%">Asesor</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jadwal as $item)
           <tr>
                <td>{{ $item->id_jadwal }}</td>
                <td>{{ $item->nama_skema }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_ujian)->format('d-m-Y') }}</td>
                <td>{{ $item->waktu_mulai }}</td>
                <td>{{ $item->waktu_selesai }}</td>
                <td>{{ $item->lokasi_ujian }}</td>
                <td>{{ $item->nama_asesor }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Belum ada jadwal</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <br></br>

</div>

@endsection