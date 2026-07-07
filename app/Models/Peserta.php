<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    protected $table = 'peserta';
    protected $primaryKey = 'nim';     
    public    $incrementing = false;   
    protected $keyType    = 'string';
    
    protected $fillable = [
        'nama_peserta',
        'nim',
        'tempat_lahir_peserta',
        'tanggal_lahir_peserta',
        'jenis_kelamin',
        'kewarganegaraan',
        'alamat_peserta',
        'kode_pos',
        'nomor_telepon_rumah_peserta',
        'nomor_telepon_kantor_peserta',
        'nomor_handphone_peserta',
        'email_peserta',
        'pendidikan_peserta',
        'skema',
        'skema_sertifikasi',
        'fakultas',
        'prodi',
        'semester',
        'ipk'
    ];
    
    public function pendaftaran()
    {
        return $this->hasOne(Pendaftaran::class, 'nim', 'nim');
    }
}