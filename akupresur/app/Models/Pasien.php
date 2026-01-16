<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    use HasFactory;

    protected $fillable = ['nama','jenis_kelamin','alamat','umur','no_telepon'];

    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class);
    }
}
