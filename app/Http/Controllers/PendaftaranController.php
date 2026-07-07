<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Peserta;
use App\Models\Pendaftaran;

class PendaftaranController extends Controller
{
    // Mapping skema -> fakultas & prodi
    private $skemaMap = [
        'Akuntansi' => [
            'fakultas' => 'Ekonomi dan Bisnis',
            'prodi'    => ['Akuntansi','Manajemen', 'Perdagangan Internasional'],
        ],
        'Bahasa Inggris' => [
            'fakultas' => 'Ilmu Budaya',
            'prodi'    => ['Bahasa Jepang', 'Bahasa Inggris'],
        ],
        'Multimedia' => [
            'fakultas' => 'Desain Komunikasi Visual',
            'prodi'    => ['Desain Grafis', 'Multimedia'],
        ],
        'Manajemen' => [
            'fakultas' => 'Ekonomi dan Bisnis',
            'prodi'    => ['Akuntansi','Manajemen', 'Perdagangan Internasional'],
        ],
        'Teknik Informatika / Sistem Informasi' => [
            'fakultas' => 'Teknik',
            'prodi'    => ['Teknik Informatika', 'Teknik Industri','Sistem Informasi', 'Teknik Elektro', 'Teknik Mesin', 'Teknik Sipil'],
        ],
    ];

    public function index()
    {
        return view('pendaftaran.home_pendaftaran');
    }

    public function show($skema)
    {
        $mapping = [
            'akuntansi'                            => 'Akuntansi',
            'bahasa-inggris'                       => 'Bahasa Inggris',
            'multimedia'                           => 'Multimedia',
            'manajemen'                            => 'Manajemen',
            'teknik-informatika-sistem-informasi'  => 'Teknik Informatika / Sistem Informasi',
        ];

        $skema     = $mapping[$skema] ?? 'Tidak diketahui';
        $user      = Auth::user();
        $fakultas  = $this->skemaMap[$skema]['fakultas'] ?? '-';
        $prodiList = $this->skemaMap[$skema]['prodi'] ?? [];

        return view('pendaftaran.form_pendaftaran', compact('skema', 'user', 'fakultas', 'prodiList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_peserta'            => 'required',
            'nim'                     => 'required',
            'tempat_lahir_peserta'    => 'required',
            'tanggal_lahir_peserta'   => 'required|date',
            'jenis_kelamin'           => 'required',
            'kewarganegaraan'         => 'required',
            'alamat_peserta'          => 'required',
            'kode_pos'                => 'required',
            'nomor_handphone_peserta' => 'required',
            'email_peserta'           => 'required|email',
            'pendidikan_peserta'      => 'required',
            'skema'                   => 'required',
            'skema_sertifikasi'       => 'required',
            'fakultas'                => 'required|string',
            'prodi'                   => 'required',
            'semester'                => 'required',
            'ipk'                     => 'required',
        ]);

        // Generate id_pendaftaran otomatis: PDF-YYYYMMDD-NIM
        $id_pendaftaran = 'PDF-' . now()->format('Ymd') . '-' . $request->nim;

        Peserta::updateOrCreate(
            ['nim' => $request->nim],
            [
                'nama_peserta'                  => $request->nama_peserta,
                'nim'                           => $request->nim,
                'tempat_lahir_peserta'          => $request->tempat_lahir_peserta,
                'tanggal_lahir_peserta'         => $request->tanggal_lahir_peserta,
                'jenis_kelamin'                 => $request->jenis_kelamin,
                'kewarganegaraan'               => $request->kewarganegaraan,
                'alamat_peserta'                => $request->alamat_peserta,
                'kode_pos'                      => $request->kode_pos,
                'nomor_telepon_rumah_peserta'   => $request->nomor_telepon_rumah_peserta,
                'nomor_telepon_kantor_peserta'  => $request->nomor_telepon_kantor_peserta,
                'nomor_handphone_peserta'       => $request->nomor_handphone_peserta,
                'email_peserta'                 => $request->email_peserta,
                'pendidikan_peserta'            => $request->pendidikan_peserta,
                'skema'                         => $request->skema,
                'skema_sertifikasi'             => $request->skema_sertifikasi,
                'fakultas'                      => $request->fakultas,
                'prodi'                         => $request->prodi,
                'semester'                      => $request->semester,
                'ipk'                           => $request->ipk,
            ]);

        Pendaftaran::create([
            'id_pendaftaran'     => $id_pendaftaran,
            'nim'                => $request->nim,
            'tanggal_daftar'     => now()->toDateString(),
            'status_pendaftaran' => 'Menunggu',
        ]);

        return redirect()->route('pendaftaran_sukses', ['id' => $id_pendaftaran])
                         ->with('success', 'Pendaftaran berhasil disimpan!');
    }
}