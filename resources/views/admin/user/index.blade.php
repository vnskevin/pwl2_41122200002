@extends('layouts.app_admin')

@section('content')

<div class="admin-wrapper">

    {{-- HEADER --}}
    <div class="admin-header">
        <div>
            <h2>Manajemen Data User</h2>
            <p class="admin-subtitle">Kelola seluruh akun pengguna sistem LSP Widyatama.</p>
        </div>
        <a href="{{ route('admin.user.create') }}" class="btn-tambah">+ Tambah User</a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">✗ {{ session('error') }}</div>
    @endif

    {{-- SEARCH & FILTER --}}
    <form method="GET" action="{{ route('admin.user.index') }}" class="admin-filter-form">
        <div class="filter-row">
            <div class="filter-search">
                <input type="text" name="search" placeholder="Cari nama atau email..." value="{{ request('search') }}">
            </div>
            <div class="filter-select">
                <select name="role">
                    <option value="">-- Semua Role --</option>
                    <option value="admin"   {{ request('role') == 'admin'   ? 'selected' : '' }}>Admin</option>
                    <option value="peserta" {{ request('role') == 'peserta' ? 'selected' : '' }}>Peserta</option>
                    <option value="asesor"  {{ request('role') == 'asesor'  ? 'selected' : '' }}>Asesor</option>
                </select>
            </div>
            <button type="submit" class="btn-filter">Cari</button>
            <a href="{{ route('admin.user.index') }}" class="btn-reset">Reset</a>
        </div>
    </form>

    {{-- INFO --}}
    <div class="admin-info-row">
        <span>Total: <strong>{{ $users->total() }}</strong> user ditemukan</span>
    </div>

    {{-- TABEL --}}
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Verified</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $u)
                <tr>
                    <td>{{ $users->firstItem() + $index }}</td>
                    <td>
                        <div class="user-avatar-name">
                            <div class="avatar">{{ strtoupper(substr($u->name, 0, 1)) }}</div>
                            <strong>{{ $u->name }}</strong>
                            @if($u->id == auth()->id())
                                <span class="badge-you">Anda</span>
                            @endif
                        </div>
                    </td>
                    <td>{{ $u->email }}</td>
                    <td>
                        <span class="badge-role badge-{{ $u->role }}">{{ ucfirst($u->role) }}</span>
                    </td>
                    <td>
                        @if($u->email_verified_at)
                            <span class="verified">✓ Terverifikasi</span>
                        @else
                            <span class="unverified">✗ Belum</span>
                        @endif
                    </td>
                    <td>{{ \Carbon\Carbon::parse($u->created_at)->format('d M Y') }}</td>
                    <td>
                        <div class="aksi-group">
                            <a href="{{ route('admin.user.edit', $u->id) }}" class="btn-edit">Edit</a>
                            @if($u->id != auth()->id())
                            <form method="POST" action="{{ route('admin.user.destroy', $u->id) }}"
                                  onsubmit="return confirm('Yakin hapus user {{ $u->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-hapus">Hapus</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty-row">Tidak ada user ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="admin-pagination">
        {{ $users->links() }}
    </div>

</div>

<style>
.admin-wrapper {
    max-width: 1200px;
    margin: 32px auto;
    padding: 0 24px;
    font-family: 'Segoe UI', sans-serif;
}

.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 24px;
}

.admin-header h2 {
    font-size: 1.6rem;
    font-weight: 700;
    color: #1a2340;
    margin: 0 0 4px 0;
}

.admin-subtitle {
    font-size: 0.88rem;
    color: #6b7280;
    margin: 0;
}

.btn-tambah {
    padding: 10px 20px;
    background: #1a2340;
    color: #fff;
    border-radius: 8px;
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
    transition: background .2s;
}
.btn-tambah:hover { background: #2d3d6b; }

.alert {
    padding: 12px 18px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 0.9rem;
    font-weight: 500;
}
.alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
.alert-error   { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

.admin-filter-form {
    background: #f8f9fc;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 16px 20px;
    margin-bottom: 16px;
}

.filter-row {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}

.filter-search input {
    padding: 9px 14px;
    border: 1px solid #d1d5db;
    border-radius: 7px;
    font-size: 0.88rem;
    width: 260px;
    outline: none;
    transition: border-color .2s;
}
.filter-search input:focus { border-color: #4f6ef7; }

.filter-select select {
    padding: 9px 14px;
    border: 1px solid #d1d5db;
    border-radius: 7px;
    font-size: 0.88rem;
    background: #fff;
    outline: none;
    cursor: pointer;
}

.btn-filter {
    padding: 9px 20px;
    background: #1a2340;
    color: #fff;
    border: none;
    border-radius: 7px;
    font-size: 0.88rem;
    font-weight: 600;
    cursor: pointer;
    transition: background .2s;
}
.btn-filter:hover { background: #2d3d6b; }

.btn-reset {
    padding: 9px 16px;
    background: #fff;
    color: #6b7280;
    border: 1px solid #d1d5db;
    border-radius: 7px;
    font-size: 0.88rem;
    text-decoration: none;
    transition: border-color .2s;
}
.btn-reset:hover { border-color: #9ca3af; }

.admin-info-row {
    font-size: 0.85rem;
    color: #6b7280;
    margin-bottom: 10px;
}
.admin-info-row strong { color: #1a2340; }

.admin-table-wrap {
    overflow-x: auto;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 1px 4px rgba(0,0,0,.06);
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.875rem;
    background: #fff;
}

.admin-table thead {
    background: #1a2340;
    color: #fff;
}

.admin-table thead th {
    padding: 13px 15px;
    text-align: left;
    font-weight: 600;
    font-size: 0.8rem;
    letter-spacing: 0.03em;
    text-transform: uppercase;
    white-space: nowrap;
}

.admin-table tbody tr {
    border-bottom: 1px solid #f0f0f0;
    transition: background .15s;
}
.admin-table tbody tr:hover { background: #f8f9ff; }

.admin-table tbody td {
    padding: 12px 15px;
    color: #374151;
    vertical-align: middle;
}

.empty-row {
    text-align: center;
    color: #9ca3af;
    padding: 40px 0 !important;
    font-style: italic;
}

/* AVATAR */
.user-avatar-name {
    display: flex;
    align-items: center;
    gap: 10px;
}

.avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: #1a2340;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.85rem;
    flex-shrink: 0;
}

.badge-you {
    background: #fef3c7;
    color: #92400e;
    padding: 2px 7px;
    border-radius: 4px;
    font-size: 0.72rem;
    font-weight: 600;
}

/* ROLE BADGE */
.badge-role {
    padding: 3px 10px;
    border-radius: 5px;
    font-size: 0.78rem;
    font-weight: 600;
}
.badge-admin   { background: #ede9fe; color: #5b21b6; }
.badge-peserta { background: #eff6ff; color: #1d4ed8; }
.badge-asesor  { background: #f0fdf4; color: #15803d; }

/* VERIFIED */
.verified   { color: #15803d; font-size: 0.82rem; font-weight: 500; }
.unverified { color: #dc2626; font-size: 0.82rem; }

/* AKSI */
.aksi-group {
    display: flex;
    gap: 6px;
    align-items: center;
}

.btn-edit {
    padding: 5px 14px;
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
    border-radius: 6px;
    font-size: 0.8rem;
    font-weight: 600;
    text-decoration: none;
    transition: background .2s;
}
.btn-edit:hover { background: #dbeafe; }

.btn-hapus {
    padding: 5px 14px;
    background: #fef2f2;
    color: #dc2626;
    border: 1px solid #fecaca;
    border-radius: 6px;
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
    transition: background .2s;
}
.btn-hapus:hover { background: #fee2e2; }

.admin-pagination {
    margin-top: 20px;
    display: flex;
    justify-content: center;
}
</style>

@endsection