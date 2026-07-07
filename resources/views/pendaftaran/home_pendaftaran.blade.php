@extends('layouts.pendaftaran')

@section('content')

<section class="hero">

<h1>LSP WIDYATAMA</h1>

<h2>Pilih Skema yang Diinginkan</h2>

</section>


<div class="card-container">

    <div class="pendaftaran-card">
        <div class ="pendaftaran-header">
            Akuntansi
        </div>

        <div class ="pendaftaran-body">
            <ul>
                <li>Teknisi Akuntansi Muda</li>
                <li>Teknisi Akuntansi Madya</li>
                <li>Teknisi Akuntansi Ahli</li>
            </ul>
        </div>

        <div class ="pendaftaran-btn">
        <a href="{{ route('form_pendaftaran', 'akuntansi') }}">Daftar</a>    
        </div>
    </div>

    <div class="pendaftaran-card">
        <div class ="pendaftaran-header">
            Bahasa Inggris
        </div>

        <div class ="pendaftaran-body">
            <ul>
                <li>Executive</li>
                <li>Administrative Assistant</li>
            </ul>
        </div>

        <div class ="pendaftaran-btn">
        <a href="{{ route('form_pendaftaran', 'bahasa-inggris') }}">Daftar</a>
        </div>
    </div>

    <div class="pendaftaran-card">
        <div class ="pendaftaran-header">
            Multimedia
        </div>

        <div class ="pendaftaran-body">
            <ul>
                <li>Fotografer Muda</li>
            </ul>
        </div>

        <div class ="pendaftaran-btn">
        <a href="{{ route('form_pendaftaran', 'multimedia') }}">Daftar</a>
        </div>
    </div>

    <div class="pendaftaran-card">
        <div class ="pendaftaran-header">    
            Manajemen
        </div>

        <div class ="pendaftaran-body">
                <ul>
                    <li>Tenaga Pemasar Manajerial</li>
                    <li>Certified Liaison Officer Specialist</li>
                    <li>Kewirausahaan Industri</li>
                    <li>Tenaga Pengadaan Barang / Jasa</li>
                    <li>Tenaga Ahli MSDM</li>
                    <li>Wealth Management</li>
                    <li>Teknisi Bidang Ekspor Impor</li>
                </ul>
        </div>

        <div class ="pendaftaran-btn">
        <a href="{{ route('form_pendaftaran', 'manajemen') }}">Daftar</a>
        </div>
    </div>

    <div class="pendaftaran-card">
        <div class ="pendaftaran-header">
            Teknik Informatika <br>
            / Sistem Informasi
        </div>

        <div class ="pendaftaran-body">
            <ul>
                <li>Junior Web Programmer</li>
                <li>Junior Mobile Programmer</li>
                <li>Enterprise Architecture Design</li>
                <li>Database Administrator</li>
                <li>Data Warehouse Directior</li>
                <li>Big Data Scientist</li>
            </ul>
        </div>

        <div class ="pendaftaran-btn">
        <a href="{{ route('form_pendaftaran', 'teknik-informatika-sistem-informasi') }}">Daftar</a>
        </div>
    </div>
</div>

@include('layouts.footer')

@endsection