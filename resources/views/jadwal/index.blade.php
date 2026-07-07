@extends('layouts.app')

@section('content')

<div class="container-admin">

    <h2 class="page-title">Jadwal Uji Sertifikasi</h2>
    <p class="page-subtitle">Berikut jadwal uji yang tersedia.</p>

    <div class="card-box">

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

    </div>

</div>

@endsection