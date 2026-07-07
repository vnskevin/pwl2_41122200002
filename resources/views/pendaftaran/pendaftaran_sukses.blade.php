@extends('layouts.pendaftaran')

@section('content')

<div class="sukses-wrapper">

    <div class="sukses-box">

        <div class="sukses-icon">✅</div>

        <h2>Pendaftaran Berhasil!</h2>
        <p>Terima kasih, <strong>{{ $pendaftaran->peserta->nama_peserta }}</strong>.</p>
        <p>Pendaftaran sertifikasi kamu telah berhasil disimpan.</p>

        <div class="sukses-id">
            <span>ID Pendaftaran Kamu:</span>
            <strong>{{ $pendaftaran->id_pendaftaran }}</strong>
        </div>

        <div class="sukses-detail">
            <table>
                <tr>
                    <td>NIM</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->nim }}</td>
                </tr>
                <tr>
                    <td>Skema</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->peserta->skema }}</td>
                </tr>
                <tr>
                    <td>Skema Sertifikasi</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->peserta->skema_sertifikasi }}</td>
                </tr>
                <tr>
                    <td>Tanggal Daftar</td>
                    <td>:</td>
                    <td>{{ \Carbon\Carbon::parse($pendaftaran->tanggal_daftar)->format('d M Y') }}</td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td>:</td>
                    <td><span class="badge-status">{{ $pendaftaran->status_pendaftaran }}</span></td>
                </tr>
            </table>
        </div>

        <p class="sukses-note">Simpan ID pendaftaran ini untuk keperluan selanjutnya.</p>

        <a href="/" class="btn-home">Kembali ke Beranda</a>

    </div>

</div>

@endsection