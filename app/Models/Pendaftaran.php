<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $table      = 'pendaftaran';
    protected $primaryKey = 'id_pendaftaran';
    public $incrementing  = false;
    public $timestamps    = false;
    protected $keyType    = 'string';

    protected $fillable = [
        'id_pendaftaran',
        'nim',
        'tanggal_daftar',
        'status_pendaftaran',
        'id_jadwal',
    ];

    // Relasi ke peserta
    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'nim', 'nim');
    }
}