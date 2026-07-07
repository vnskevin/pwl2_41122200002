<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JadwalUji;
use App\Models\User;

class JadwalUjiController extends Controller
{
    public function index()
    {
        $jadwal = JadwalUji::all();
        $asesor = User::where('role', 'asesor')->get();
        return view('admin.jadwal.index', compact('jadwal', 'asesor'));
    }

    public function store(Request $request)
    {
    $request->validate([
        'tanggal' => 'required|date',
        'waktu_mulai' => 'required',
        'waktu_selesai' => 'required|after:waktu_mulai',
        'lokasi' => 'required',
        'asesor' => 'required'
    ]);

     // ambil tanggal hari ini
    $tanggal = date('Ymd');

    // hitung jumlah data hari ini
    $count = JadwalUji::whereDate('created_at', today())->count() + 1;

    // format nomor urut
    $no = str_pad($count, 3, '0', STR_PAD_LEFT);

    // buat ID
    $id = "JDW-$tanggal-$no";

    JadwalUji::create([
        'id_jadwal' => $id,
        'nama_skema'     => $request->skema,
        'tanggal_ujian' => $request->tanggal,
        'waktu_mulai' => $request->waktu_mulai,
        'waktu_selesai' => $request->waktu_selesai,
        'lokasi_ujian' => $request->lokasi,
        'nama_asesor' => $request->asesor
    ]);

        return redirect()->route('admin.jadwal.index')
        ->with('success', 'Jadwal berhasil disimpan!');
    }
}