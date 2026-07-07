<!DOCTYPE html>
<html>
<head>
<title>LSP Widyatama</title>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

@extends('layouts.app')

@section('content')

<body>

<section class="hero">

<h1>Sertifikasi Kompetensi Profesional</h1>

<p>
LSP Widyatama menyediakan layanan sertifikasi kompetensi untuk meningkatkan kualitas tenaga profesional.
</p>

<a href="{{ url('/pendaftaran') }}" class="btn-daftar">Daftar Sertifikasi</a>

</section>


<section class="features">

<h2>Keunggulan LSP Widyatama</h2>

<div class="features-container">

<div class="card">
<h3>Asesor Profesional</h3>
<p>Didukung oleh asesor berpengalaman dan tersertifikasi.</p>
</div>

<div class="card">
<h3>Skema Sertifikasi</h3>
<p>Berbagai skema sertifikasi sesuai standar industri.</p>
</div>

<div class="card">
<h3>Uji Kompetensi</h3>
<p>Proses uji kompetensi yang transparan dan terpercaya.</p>
</div>

</div>

</section>


<section class="skema">

<h2>Skema Sertifikasi</h2>

<div class="skema-container">

<div class="skema-card">
    <h4>Manajemen</h4>
    <div class="skema-dropdown">
        <p>Tenaga Pemasar Manajerial</p>
        <p>Certified Liaison Officer Specialist</p>
        <p>Kewirausahaan Industri</p>
        <p>Tenaga Pengadaan Barang / Jasa</p>
        <p>Tenaga Ahli MSDM</p>
        <p>Wealth Management</p>
        <p>Teknisi Bidang Ekspor Impor</p>
    </div>
</div>

<div class="skema-card">
    <h4>Teknik Informatika / Sistem Informasi</h4>
    <div class="skema-dropdown">
        <p>Junior Web Programmer</p>
        <p>Junior Mobile Programmer</p>
        <p>Enterprise Architecture Design</p>
        <p>Database Administrator</p>
        <p>Data Warehouse Directior</p>
        <p>Big Data Scientist</p>
    </div>
</div> 

<div class="skema-card">
    <h4>Akuntansi</h4>
    <div class="skema-dropdown">
        <p>Teknisi Akuntansi Muda</p>
        <p>Teknisi Akuntansi Madya</p>
        <p>Teknisi Akuntansi Ahli</p>
    </div>
</div>

<div class="skema-card">
    <h4>Bahasa Inggris</h4>
    <div class="skema-dropdown">
        <p>Executive</p>
        <p>Administrative Assistant</p>
    </div>
</div>

<div class="skema-card">
    <h4>Multimedia</h4>
    <div class="skema-dropdown">
        <p>Fotografer Muda</p>
    </div>  

</div>

</section>

</body>

<script>
document.querySelectorAll('.skema-card').forEach(card => {
    card.addEventListener('click', () => {

        // kalau mau hanya 1 yang kebuka (accordion)
        document.querySelectorAll('.skema-card').forEach(c => {
            if (c !== card) {
                c.classList.remove('active');
            }
        });

        // toggle buka/tutup
        card.classList.toggle('active');
    });
});
</script>

@include('layouts.footer')	

</html>
@endsection