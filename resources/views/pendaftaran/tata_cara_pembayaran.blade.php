@extends('layouts.pendaftaran')

@section('content')

<div class="pembayaran-wrapper">

    {{-- JUDUL --}}
    <div class="pembayaran-title">
        <h2>TATA CARA PEMBAYARAN</h2>
        <div class="pembayaran-underline"></div>
        <p class="pembayaran-desc">
            Pembayaran biaya sertifikasi LSP Widyatama dapat dilakukan melalui beberapa metode
            berikut. Pastikan Anda menyimpan bukti pembayaran dan mencantumkan keterangan yang
            benar agar pembayaran dapat diverifikasi dengan cepat.
        </p>
    </div>

    {{-- DROPDOWN PILIH METODE --}}
    <div class="pembayaran-select-wrap">
        <label for="metode">Pilih Metode Pembayaran :</label>
        <select id="metode" onchange="tampilkanMetode(this.value)">
            <option value="">-- Pilih --</option>
            <option value="mandiri">Bank Mandiri</option>
            <option value="bca">Bank BCA</option>
            <option value="linkaja">LinkAja</option>
        </select>
    </div>

    {{-- KONTEN MANDIRI --}}
    <div class="metode-box" id="box-mandiri">
        <div class="metode-header mandiri">
            <h3>Mandiri Mobile</h3>
        </div>
        <div class="metode-body">

            <div class="metode-rekening">
                <span>No. Rekening:</span>
                <strong>1310076676636</strong>
                <span>— Bank Mandiri, a.n. LSP Universitas Widyatama</span>
            </div>

            <div class="metode-section">
                <h4>Langkah Pembayaran</h4>
                <ol>
                    <li>Pilih <strong>"Bayar"</strong>.</li>
                    <li>Pilih <strong>"Pendidikan"</strong>.</li>
                    <li>Pilih <strong>"Universitas Widyatama"</strong>.</li>
                    <li>Masukkan <strong>NPM / No. VA</strong>.</li>
                    <li>Klik <strong>"Lanjutkan"</strong>.</li>
                    <li>Pilih tagihan yang akan dibayarkan.
                        <div class="metode-keterangan">
                            Bisa memilih satu tagihan, beberapa tagihan, atau semua tagihan.<br>
                            Contoh yang dipilih: <strong>BIAYA KULIAH AWAL</strong>
                        </div>
                    </li>
                    <li>Klik <strong>"Lanjutkan"</strong>.</li>
                    <li>Lanjutkan proses otentikasi.</li>
                    <li>Pembayaran selesai.</li>
                </ol>
            </div>

        </div>
    </div>

    {{-- KONTEN BCA --}}
    <div class="metode-box" id="box-bca">
        <div class="metode-header bca">
            <h3>Transfer dari BCA</h3>
        </div>
        <div class="metode-body">

            <div class="metode-rekening">
                <span>Rekening Tujuan:</span>
                <strong>1310076676636</strong>
                <span>— Bank Mandiri, a.n. LSP Universitas Widyatama</span>
            </div>

            <div class="metode-section">
                <h4>Langkah Pembayaran</h4>
                <ol>
                    <li>Pilih <strong>"Transfer"</strong>.</li>
                    <li>Pilih menu <strong>"Transfer ke Bank Lain"</strong>.</li>
                    <li>Masukkan bank tujuan <strong>"Mandiri"</strong>.</li>
                    <li>Pilih rekening yang akan dituju. Jika belum ada, daftarkan terlebih dahulu.</li>
                    <li>Masukkan nominal sesuai tagihan, <strong>TANPA BIAYA ADMIN</strong>.
                        <div class="metode-keterangan">
                            Nominal yang dimasukkan adalah nominal dari <strong>keseluruhan tagihan</strong>,
                            tidak bisa memilih salah satu tagihan.<br><br>
                            <strong>Contoh:</strong> Riska Anjani memiliki tagihan biaya kuliah sebesar
                            <strong>Rp2.000.000</strong> dan tagihan UTS susulan <strong>Rp500.000</strong>,
                            maka nominal yang dimasukkan adalah <strong>Rp2.500.000</strong>.
                        </div>
                    </li>
                    <li>Untuk layanan transfer, disarankan memilih <strong>Online (Realtime Online)</strong>.</li>
                    <li>Lanjutkan proses otentikasi.</li>
                    <li>Pembayaran selesai.</li>
                </ol>
            </div>

        </div>
    </div>

    {{-- KONTEN LINKAJA --}}
    <div class="metode-box" id="box-linkaja">
        <div class="metode-header linkaja">
            <h3>Aplikasi LinkAja</h3>
        </div>
        <div class="metode-body">

            <div class="metode-section">
                <h4>Langkah Pembayaran</h4>
                <ol>
                    <li>Pilih menu <strong>"Lainnya"</strong>.</li>
                    <li>Pilih Tab <strong>"Beli/Bayar Tagihan"</strong> → pilih menu <strong>"Pendidikan"</strong>.</li>
                    <li>Pilih <strong>"Perguruan Tinggi"</strong>.</li>
                    <li>Pilih <strong>"Universitas Widyatama"</strong>.</li>
                    <li>Pilih jenis pembayaran:
                        <div class="metode-keterangan">
                            Pilih <strong>"Pendaftaran Universitas Widyatama"</strong> untuk Biaya Pendaftaran Mahasiswa Baru Reguler B.<br>
                            Pilih <strong>"SPP Universitas Widyatama"</strong> untuk Biaya Kuliah.
                        </div>
                    </li>
                    <li>Masukkan <strong>NPM</strong> → klik <strong>"Lanjutkan"</strong>.</li>
                    <li>Klik <strong>"Konfirmasi"</strong> → selesaikan otentikasi.</li>
                    <li>Pembayaran selesai.</li>
                </ol>
            </div>

        </div>
    </div>

    {{-- NOTE --}}
    <div class="pembayaran-note">
        <div class="pembayaran-note-icon"></div>
        <p>
            Setelah melakukan pembayaran, simpan bukti transfer dan kirimkan kepada pihak LSP
            Widyatama melalui email atau langsung ke sekretariat untuk proses verifikasi.
            Cantumkan selalu <strong>Nama Lengkap, NPM, dan Skema</strong> pada keterangan transfer.
        </p>
    </div>

</div>

@include('layouts.footer')

<script>
function tampilkanMetode(nilai) {
    document.querySelectorAll('.metode-box').forEach(box => {
        box.style.display = 'none';
    });
    if (nilai) {
        const box = document.getElementById('box-' + nilai);
        if (box) {
            box.style.display = 'block';
            box.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
}

document.querySelectorAll('.metode-box').forEach(box => {
    box.style.display = 'none';
});
</script>

@endsection