@extends('layouts.app')

@section('content')

<div class="skema-page-wrapper">

    {{-- JUDUL --}}
    <div class="skema-page-title">
        <h2>SKEMA LSP WIDYATAMA</h2>
        <div class="skema-page-underline"></div>
        <p class="skema-page-desc">
            Pilih skema sertifikasi yang sesuai dengan bidang kompetensi Anda. <br>
            LSP Widyatama menyediakan berbagai skema sertifikasi yang telah diakui secara nasional.</br>    
        </p>
    </div>

    {{-- DROPDOWN FILTER --}}
    <div class="skema-filter-wrap">

        <div class="skema-filter-item">
            <label for="pilih-skema">Pilih Skema</label>
            <select id="pilih-skema" onchange="updateSubSkema(this.value)">
                <option value="">-- Pilih Skema --</option>
                <option value="ti">Teknik Informatika / Sistem Informasi</option>
                <option value="akuntansi">Akuntansi</option>
                <option value="manajemen">Manajemen</option>
                <option value="bahasa">Bahasa Inggris</option>
                <option value="multimedia">Multimedia</option>
            </select>
        </div>

        <div class="skema-filter-item">
            <label for="pilih-sub">Pilih Sub Skema</label>
            <select id="pilih-sub" onchange="tampilDetail(this.value)">
                <option value="">-- Pilih Sub Skema --</option>
            </select>
        </div>

    </div>

    {{-- DETAIL SKEMA --}}
    <div class="skema-detail-box" id="skema-detail">
        <div class="skema-detail-placeholder">
            <p>Pilih skema dan sub skema untuk melihat informasi detail.</p>
        </div>
    </div>

</div>

@include('layouts.footer')

<script>
const subSkemaMap = {
    'ti': [
        { value: 'jwp',  label: 'Junior Web Programmer' },
        { value: 'jmp',  label: 'Junior Mobile Programmer' },
        { value: 'ead',  label: 'Enterprise Architecture Designer' },
        { value: 'dba',  label: 'Database Administrator' },
        { value: 'dwd',  label: 'Data Warehouse Director' },
        { value: 'bds',  label: 'Big Data Scientist' },
    ],
    'akuntansi': [
        { value: 'tam',  label: 'Teknisi Akuntansi Muda' },
        { value: 'tama', label: 'Teknisi Akuntansi Madya' },
        { value: 'taa',  label: 'Teknisi Akuntansi Ahli' },
    ],
    'manajemen': [
        { value: 'tpm',  label: 'Tenaga Pemasar Manajerial' },
        { value: 'clos', label: 'Certified Liaison Officer Specialist' },
        { value: 'ki',   label: 'Kewirausahaan Industri' },
        { value: 'tpbj', label: 'Tenaga Pengadaan Barang / Jasa' },
        { value: 'msdm', label: 'Tenaga Ahli MSDM' },
        { value: 'wm',   label: 'Wealth Management' },
        { value: 'tbei', label: 'Teknisi Bidang Ekspor Impor' },
    ],
    'bahasa': [
        { value: 'exec', label: 'Executive' },
        { value: 'aa',   label: 'Administrative Assistant' },
    ],
    'multimedia': [
        { value: 'fm',   label: 'Fotografer Muda' },
    ],
};

const detailMap = {
    // TEKNIK INFORMATIKA
    'jwp':  { nama: 'Junior Web Programmer', skema: 'Teknik Informatika / Sistem Informasi', desc: 'Skema ini membekali peserta dengan kemampuan membuat aplikasi berbasis web menggunakan bahasa pemrograman dan framework modern.', kompetensi: ['Membuat desain UI/UX sederhana', 'Menulis kode HTML, CSS, dan JavaScript', 'Menggunakan framework web (Laravel, React, dll)', 'Melakukan pengujian dan debugging aplikasi web'] },
    'jmp':  { nama: 'Junior Mobile Programmer', skema: 'Teknik Informatika / Sistem Informasi', desc: 'Skema ini membekali peserta dengan kemampuan mengembangkan aplikasi mobile berbasis Android maupun iOS.', kompetensi: ['Merancang antarmuka aplikasi mobile', 'Mengembangkan aplikasi Android/iOS', 'Mengintegrasikan API ke dalam aplikasi mobile', 'Melakukan pengujian aplikasi mobile'] },
    'ead':  { nama: 'Enterprise Architecture Designer', skema: 'Teknik Informatika / Sistem Informasi', desc: 'Skema ini membekali peserta dengan kemampuan merancang arsitektur sistem informasi skala enterprise.', kompetensi: ['Merancang arsitektur sistem informasi', 'Menganalisis kebutuhan bisnis dan teknologi', 'Membuat blueprint arsitektur enterprise', 'Mengevaluasi dan mengoptimalkan sistem'] },
    'dba':  { nama: 'Database Administrator', skema: 'Teknik Informatika / Sistem Informasi', desc: 'Skema ini membekali peserta dengan kemampuan mengelola dan mengadministrasi basis data.', kompetensi: ['Merancang struktur basis data', 'Mengelola keamanan dan hak akses database', 'Melakukan backup dan recovery data', 'Mengoptimalkan performa database'] },
    'dwd':  { nama: 'Data Warehouse Director', skema: 'Teknik Informatika / Sistem Informasi', desc: 'Skema ini membekali peserta dengan kemampuan merancang dan mengelola data warehouse untuk keperluan analisis bisnis.', kompetensi: ['Merancang arsitektur data warehouse', 'Melakukan proses ETL (Extract, Transform, Load)', 'Membuat laporan dan dashboard analitik', 'Mengelola kualitas dan integritas data'] },
    'bds':  { nama: 'Big Data Scientist', skema: 'Teknik Informatika / Sistem Informasi', desc: 'Skema ini membekali peserta dengan kemampuan mengolah dan menganalisis data berukuran besar untuk menghasilkan insight bisnis.', kompetensi: ['Mengolah big data dengan tools seperti Hadoop/Spark', 'Melakukan analisis data dan machine learning', 'Memvisualisasikan data secara efektif', 'Menginterpretasikan hasil analisis data'] },

    // AKUNTANSI
    'tam':  { nama: 'Teknisi Akuntansi Muda', skema: 'Akuntansi', desc: 'Skema ini membekali peserta dengan kemampuan dasar dalam melakukan proses akuntansi keuangan.', kompetensi: ['Mencatat transaksi keuangan', 'Membuat jurnal dan buku besar', 'Menyusun laporan keuangan sederhana', 'Menggunakan software akuntansi dasar'] },
    'tama': { nama: 'Teknisi Akuntansi Madya', skema: 'Akuntansi', desc: 'Skema ini membekali peserta dengan kemampuan menengah dalam pengelolaan akuntansi keuangan perusahaan.', kompetensi: ['Menyusun laporan keuangan lengkap', 'Melakukan rekonsiliasi bank', 'Mengelola laporan perpajakan', 'Menganalisis laporan keuangan'] },
    'taa':  { nama: 'Teknisi Akuntansi Ahli', skema: 'Akuntansi', desc: 'Skema ini membekali peserta dengan kemampuan tingkat ahli dalam akuntansi dan pelaporan keuangan kompleks.', kompetensi: ['Menyusun laporan keuangan konsolidasi', 'Melakukan audit internal', 'Mengelola sistem pengendalian internal', 'Menyusun anggaran perusahaan'] },

    // MANAJEMEN
    'tpm':  { nama: 'Tenaga Pemasar Manajerial', skema: 'Manajemen', desc: 'Skema ini membekali peserta dengan kemampuan pemasaran pada tingkat manajerial.', kompetensi: ['Merancang strategi pemasaran', 'Mengelola tim pemasaran', 'Menganalisis pasar dan kompetitor', 'Menyusun anggaran pemasaran'] },
    'clos': { nama: 'Certified Liaison Officer Specialist', skema: 'Manajemen', desc: 'Skema ini membekali peserta dengan kemampuan sebagai penghubung antara organisasi dengan pihak eksternal.', kompetensi: ['Mengelola hubungan dengan mitra bisnis', 'Melakukan negosiasi dan komunikasi profesional', 'Menyusun laporan kerjasama', 'Mengelola protokol dan acara resmi'] },
    'ki':   { nama: 'Kewirausahaan Industri', skema: 'Manajemen', desc: 'Skema ini membekali peserta dengan kemampuan berwirausaha di sektor industri.', kompetensi: ['Menyusun rencana bisnis', 'Mengelola keuangan usaha', 'Mengidentifikasi peluang pasar', 'Mengelola operasional usaha'] },
    'tpbj': { nama: 'Tenaga Pengadaan Barang / Jasa', skema: 'Manajemen', desc: 'Skema ini membekali peserta dengan kemampuan mengelola pengadaan barang dan jasa secara profesional.', kompetensi: ['Menyusun dokumen pengadaan', 'Melakukan evaluasi penawaran', 'Mengelola kontrak pengadaan', 'Memastikan kepatuhan regulasi pengadaan'] },
    'msdm': { nama: 'Tenaga Ahli MSDM', skema: 'Manajemen', desc: 'Skema ini membekali peserta dengan kemampuan mengelola sumber daya manusia secara profesional.', kompetensi: ['Merancang sistem rekrutmen', 'Mengelola pengembangan karyawan', 'Menyusun sistem penilaian kinerja', 'Mengelola kompensasi dan benefit'] },
    'wm':   { nama: 'Wealth Management', skema: 'Manajemen', desc: 'Skema ini membekali peserta dengan kemampuan mengelola kekayaan dan portofolio investasi.', kompetensi: ['Menganalisis profil risiko nasabah', 'Merancang portofolio investasi', 'Mengelola aset dan kekayaan', 'Memberikan saran keuangan profesional'] },
    'tbei': { nama: 'Teknisi Bidang Ekspor Impor', skema: 'Manajemen', desc: 'Skema ini membekali peserta dengan kemampuan mengelola kegiatan ekspor dan impor.', kompetensi: ['Menyiapkan dokumen ekspor/impor', 'Memahami regulasi perdagangan internasional', 'Mengelola kepabeanan', 'Mengkoordinasikan pengiriman internasional'] },

    // BAHASA INGGRIS
    'exec': { nama: 'Executive', skema: 'Bahasa Inggris', desc: 'Skema ini membekali peserta dengan kemampuan berbahasa Inggris pada level eksekutif untuk keperluan bisnis internasional.', kompetensi: ['Berkomunikasi dalam bahasa Inggris tingkat lanjut', 'Melakukan presentasi bisnis dalam bahasa Inggris', 'Menulis korespondensi bisnis formal', 'Memimpin rapat dalam bahasa Inggris'] },
    'aa':   { nama: 'Administrative Assistant', skema: 'Bahasa Inggris', desc: 'Skema ini membekali peserta dengan kemampuan berbahasa Inggris untuk keperluan administrasi perkantoran.', kompetensi: ['Menulis surat dan email resmi dalam bahasa Inggris', 'Mengelola jadwal dan korespondensi', 'Berkomunikasi dengan tamu asing', 'Membuat laporan dalam bahasa Inggris'] },

    // MULTIMEDIA
    'fm':   { nama: 'Fotografer Muda', skema: 'Multimedia', desc: 'Skema ini membekali peserta dengan kemampuan dasar hingga menengah dalam bidang fotografi profesional.', kompetensi: ['Mengoperasikan kamera DSLR/mirrorless', 'Menerapkan teknik pencahayaan', 'Melakukan editing foto digital', 'Menyusun portofolio fotografi'] },
};

function updateSubSkema(skema) {
    const subSelect = document.getElementById('pilih-sub');
    const detail    = document.getElementById('skema-detail');

    // Reset sub skema
    subSelect.innerHTML = '<option value="">-- Pilih Sub Skema --</option>';

    // Reset detail
    detail.innerHTML = `
        <div class="skema-detail-placeholder">
            <p>Pilih sub skema untuk melihat informasi detail.</p>
        </div>`;

    if (!skema) return;

    const list = subSkemaMap[skema] || [];
    list.forEach(item => {
        const opt = document.createElement('option');
        opt.value       = item.value;
        opt.textContent = item.label;
        subSelect.appendChild(opt);
    });
}

function tampilDetail(nilai) {
    const detail = document.getElementById('skema-detail');

    if (!nilai || !detailMap[nilai]) {
        detail.innerHTML = `
            <div class="skema-detail-placeholder">
                <p>Pilih sub skema untuk melihat informasi detail.</p>
            </div>`;
        return;
    }

    const d = detailMap[nilai];
    detail.innerHTML = `
        <div class="skema-detail-content">
            <div class="skema-detail-header">
                <div>
                    <span class="skema-detail-badge">${d.skema}</span>
                    <h3>${d.nama}</h3>
                </div>
            </div>
            <p class="skema-detail-desc">${d.desc}</p>
            <div class="skema-detail-kompetensi">
                <h4>Unit Kompetensi</h4>
                <ul>
                    ${d.kompetensi.map(k => `<li> ${k}</li>`).join('')}
                </ul>
            </div>
        </div>
    `;
}
</script>

@endsection