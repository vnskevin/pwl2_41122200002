@extends('layouts.app_admin')

@section('content')

<div class="admin-wrapper">

    {{-- HEADER --}}
    <div class="admin-header">
        <div>
            <h2>Manajemen Data Pendaftaran</h2>
            <p class="admin-subtitle">Kelola seluruh data peserta yang telah mendaftar sertifikasi kompetensi.</p>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">✗ {{ session('error') }}</div>
    @endif

    {{-- SEARCH & FILTER --}}
    <form method="GET" action="{{ route('admin.pendaftaran.index') }}" class="admin-filter-form">
        <div class="filter-row">
            <div class="filter-search">
                <input type="text" name="search" placeholder="Cari nama, NIM, atau email..." value="{{ request('search') }}">
            </div>
            <div class="filter-select">
                <select name="skema">
                    <option value="">-- Semua Skema --</option>
                    @foreach($skemaList as $s)
                        <option value="{{ $s }}" {{ request('skema') == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-select">
                <select name="skema_sertifikasi">
                    <option value="">-- Semua Sertifikasi --</option>
                    @foreach($sertifikasiList as $ss)
                        <option value="{{ $ss }}" {{ request('skema_sertifikasi') == $ss ? 'selected' : '' }}>{{ $ss }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-filter">Cari</button>
            <a href="{{ route('admin.pendaftaran.index') }}" class="btn-reset">Reset</a>
        </div>
    </form>

    {{-- INFO HASIL --}}
    <div class="admin-info-row">
        <span>Total: <strong>{{ $peserta->total() }}</strong> data ditemukan</span>
    </div>

    {{-- TABEL --}}
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>NIM</th>
                    <th>Nama Peserta</th>
                    <th>Prodi / Semester</th>
                    <th>Skema</th>
                    <th>Sertifikasi</th>
                    <th>IPK</th>
                    <th>Kontak</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peserta as $index => $p)
                <tr>
                    <td>{{ $peserta->firstItem() + $index }}</td>
                    <td><span class="badge-nim">{{ $p->nim }}</span></td>
                    <td>
                        <strong>{{ $p->nama_peserta }}</strong><br>
                        <small>{{ $p->email_peserta }}</small>
                    </td>
                    <td>
                        {{ $p->prodi }}<br>
                        <small>Semester {{ $p->semester }} — {{ $p->fakultas }}</small>
                    </td>
                    <td>{{ $p->skema }}</td>
                    <td><span class="badge-sertif">{{ $p->skema_sertifikasi }}</span></td>
                    <td>{{ number_format($p->ipk, 2) }}</td>
                    <td>
                        {{ $p->nomor_handphone_peserta }}<br>
                        <small>{{ $p->jenis_kelamin }}</small>
                    </td>
                    <td>
                        <div class="aksi-group">
                            <a href="{{ route('admin.pendaftaran.edit', $p->nim) }}" class="btn-edit">Edit</a>
                            <form method="POST" action="{{ route('admin.pendaftaran.destroy', $p->nim) }}"
                                  onsubmit="return confirm('Yakin hapus data {{ $p->nama_peserta }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-hapus">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="empty-row">Tidak ada data pendaftaran ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="admin-pagination">
        {{ $peserta->links() }}
    </div>

</div>

@endsection