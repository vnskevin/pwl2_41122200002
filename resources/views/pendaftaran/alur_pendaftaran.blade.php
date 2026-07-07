@extends('layouts.pendaftaran')

@section('content')

<div class="alur-wrapper">

    <div class="alur-title">
        <h2>ALUR PENDAFTARAN</h2>
        <div class="alur-underline"></div>
    </div>

    <div class="alur-grid">

        <div class="alur-item">
            <div class="alur-number">1</div>
            <div class="alur-content">
                <h3>KUNJUNGI WEBSITE LSP</h3>
                <p>
                    Pastikan Anda mengunjungi website resmi
                    <a href="https://lsp.widyatama.ac.id/" target="_blank">lsp.widyatama.ac.id</a>
                    agar mendapatkan informasi terbaru dan akurat mengenai proses pendaftaran sertifikasi.
                </p>
            </div>
        </div>

        <div class="alur-item">
            <div class="alur-number">2</div>
            <div class="alur-content">
                <h3>DAFTAR & LOGIN</h3>
                <p>
                    Untuk melakukan pendaftaran LSP Widyatama, peserta diwajibkan untuk memiliki akun LSP Widyatama.
                    Peserta perlu membuat akun apabila belum pernah membuat akun LSP Widyatama, 
                    sedangkan untuk yang sudah memiliki akun dipersilahkan unutk login. 
                </p>
            </div>
        </div>

        <div class="alur-item">
            <div class="alur-number">3</div>
            <div class="alur-content">
                <h3>KONSULTASI & PILIH SKEMA</h3>
                <p>
                    Skema sertifikasi yang tersedia dapat berbeda tergantung pada bidang yang
                    dipilih. Pastikan untuk membaca dengan teliti agar tidak terlewatkan
                    informasi penting.
                </p>
            </div>
        </div>

        <div class="alur-item">
            <div class="alur-number">4</div>
            <div class="alur-content">
                <h3>ISI FORMULIR ONLINE</h3>
                <p>
                    Formulir pendaftaran dapat diisi secara online melalui website LSP Widyatama.
                    Pilih skema sertifikasi yang sesuai lalu lengkapi data diri Anda dengan benar.
                </p>
            </div>
        </div>

        <div class="alur-item">
            <div class="alur-number">5</div>
            <div class="alur-content">
                <h3>VERIFIKASI & PRA-ASESMEN</h3>
                <p>
                    Admin LSP Widyatama akan memeriksa kelengkapan berkas peserta. 
                    Jika dinyatakan Lengkap dan Relevan, Pihak LSP akan mengirim jadwal uji kompetensi melalui website. 
                </p>
            </div>
        </div>

        <div class="alur-item">
            <div class="alur-number">6</div>
            <div class="alur-content">
                <h3>PELAKSANAAN ASESMEN</h3>
                <p>
                    Peserta wajib hadir sesuai jadwal yang telah ditentukan.
                    Hasil akhirnya adalah rekomendasi dari Asesor apakah kamu dinyatakan K (Kompeten) atau BK (Belum Kompeten).
                </p>
            </div>
        </div>
    </div>

    <div class="alur-note">
        <div class="alur-note-icon">📢</div>
        <p>Note: Pastikan untuk selalu memantau akun media sosial resmi atau situs web LSP Widyatama 
            untuk mengetahui jadwal gelombang pendaftaran yang sedang dibuka, 
            dikarenakan setiap skema terkadang memiliki kuota terbatas.
        </p>
    </div>

</div>

@include('layouts.footer')

@endsection