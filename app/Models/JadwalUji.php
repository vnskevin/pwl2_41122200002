<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalUji extends Model
{
    protected $table = 'jadwal_uji';
    protected $primaryKey = 'id_jadwal';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
    'id_jadwal',
    'nama_skema',
    'tanggal_ujian',
    'waktu_mulai',
    'waktu_selesai',
    'lokasi_ujian',
    'nama_asesor'
    ];
}