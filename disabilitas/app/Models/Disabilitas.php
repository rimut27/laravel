<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disabilitas extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'jenis_disabilitas',
        'tingkat_disabilitas',
        'alat_bantu',
        'pendidikan_pekerjaan',
        'keterangan_tambahan',
        'foto',
    ];
}
