@extends('layouts.app_admin')

@section('content')
<section class="hero">
    <h1>Dashboard Admin LSP Widyatama</h1>
    <p>Kelola data peserta dan sertifikasi LSP Widyatama.</p>
</section> <section class="features">
    <h2>Fitur Dashboard Admin</h2>

    <div class="features-container">
        <div class="card">
            <h3>Kelola User</h3>
            <p>Melihat dan mengelola data seluruh user (peserta & admin).</p>
        </div>

        <div class="card">
            <h3>Kelola Pendaftaran</h3>
            <p>Melihat dan mengelola pendaftaran peserta.</p>
        </div>

        <div class="card">
            <h3>Jadwal Uji</h3>
            <p>Melihat dan mengelola jadwal sertifikasi.</p>
        </div>
    </div>
</section>
@endsection