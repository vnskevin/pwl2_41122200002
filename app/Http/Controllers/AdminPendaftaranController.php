<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPendaftaranController extends Controller
{
    /**
     * Tampilkan semua data pendaftaran dengan search & filter
     */
    public function index(Request $request)
    {
        $query = DB::table('peserta');

        // Search by nama atau nim
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_peserta', 'LIKE', "%{$search}%")
                  ->orWhere('nim', 'LIKE', "%{$search}%")
                  ->orWhere('email_peserta', 'LIKE', "%{$search}%");
            });
        }

        // Filter by skema
        if ($request->filled('skema')) {
            $query->where('skema', $request->skema);
        }

        // Filter by skema_sertifikasi
        if ($request->filled('skema_sertifikasi')) {
            $query->where('skema_sertifikasi', $request->skema_sertifikasi);
        }

        $peserta = $query->orderBy('nim')->paginate(10)->withQueryString();

        // Ambil semua skema unik untuk dropdown filter
        $skemaList = DB::table('peserta')->select('skema')->distinct()->pluck('skema');
        $sertifikasiList = DB::table('peserta')->select('skema_sertifikasi')->distinct()->pluck('skema_sertifikasi');

        return view('admin.pendaftaran.index', compact('peserta', 'skemaList', 'sertifikasiList'));
    }

    /**
     * Tampilkan form edit data peserta
     */
    public function edit($nim)
    {
        $peserta = DB::table('peserta')->where('nim', $nim)->first();

        if (!$peserta) {
            return redirect()->route('admin.pendaftaran.index')->with('error', 'Data peserta tidak ditemukan.');
        }

        return view('admin.pendaftaran.edit', compact('peserta'));
    }

    /**
     * Update data peserta
     */
    public function update(Request $request, $nim)
    {
        $request->validate([
            'nama_peserta'     => 'required|string|max:255',
            'fakultas'         => 'required|string|max:255',
            'prodi'            => 'required|string|max:255',
            'email_peserta'    => 'required|email|max:50',
            'semester'         => 'required|integer|min:1|max:14',
            'ipk'              => 'required|numeric|min:0|max:4',
            'pendidikan_peserta' => 'required|in:SMA/SMK,D3,S1,S2,S3',
            'tempat_lahir_peserta' => 'required|string|max:100',
            'tanggal_lahir_peserta' => 'nullable|date',
            'jenis_kelamin'    => 'nullable|in:Laki-laki,Perempuan',
            'kewarganegaraan'  => 'required|string|max:100',
            'alamat_peserta'   => 'required|string|max:1000',
            'kode_pos'         => 'required|string|max:10',
            'nomor_handphone_peserta' => 'required|string|max:20',
            'skema'            => 'required|string|max:100',
            'skema_sertifikasi' => 'required|string|max:100',
        ]);

        DB::table('peserta')->where('nim', $nim)->update([
            'nama_peserta'              => $request->nama_peserta,
            'fakultas'                  => $request->fakultas,
            'prodi'                     => $request->prodi,
            'email_peserta'             => $request->email_peserta,
            'semester'                  => $request->semester,
            'ipk'                       => str_replace(',', '.', $request->ipk),
            'pendidikan_peserta'        => $request->pendidikan_peserta,
            'tempat_lahir_peserta'      => $request->tempat_lahir_peserta,
            'tanggal_lahir_peserta'     => $request->tanggal_lahir_peserta,
            'jenis_kelamin'             => $request->jenis_kelamin,
            'kewarganegaraan'           => $request->kewarganegaraan,
            'alamat_peserta'            => $request->alamat_peserta,
            'kode_pos'                  => $request->kode_pos,
            'nomor_telepon_rumah_peserta'  => $request->nomor_telepon_rumah_peserta,
            'nomor_telepon_kantor_peserta' => $request->nomor_telepon_kantor_peserta,
            'nomor_handphone_peserta'   => $request->nomor_handphone_peserta,
            'skema'                     => $request->skema,
            'skema_sertifikasi'         => $request->skema_sertifikasi,
        ]);

        return redirect()->route('admin.pendaftaran.index')->with('success', 'Data peserta berhasil diperbarui.');
    }

    /**
     * Hapus data peserta
     */
    public function destroy($nim)
    {
        $exists = DB::table('peserta')->where('nim', $nim)->exists();

        if (!$exists) {
            return redirect()->route('admin.pendaftaran.index')->with('error', 'Data peserta tidak ditemukan.');
        }

        DB::table('peserta')->where('nim', $nim)->delete();

        return redirect()->route('admin.pendaftaran.index')->with('success', 'Data peserta berhasil dihapus.');
    }
}