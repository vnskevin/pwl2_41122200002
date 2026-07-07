<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JadwalUji;

class JadwalUjiPesertaController extends Controller
{
public function index()
{
    $jadwal = JadwalUji::latest()->get();
    return view('jadwal.index', compact('jadwal'));
}
};