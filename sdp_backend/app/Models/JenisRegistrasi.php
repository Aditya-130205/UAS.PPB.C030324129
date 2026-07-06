<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisRegistrasi extends Model
{
    use HasFactory;

    // TAMBAHKAN BARIS INI:
    protected $primaryKey = 'id_jenis_registrasi';

    // Pastikan ini juga bertipe string kalau di database berupa text/varchar
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'id_jenis_registrasi',
        'jenis_registrasi',
        'urutan_tampil',
        'keterangan',
        'keperluan_peradilan',
    ];
}
