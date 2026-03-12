<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Yayasan extends Model
{
     use HasFactory;

    protected $fillable = [
        'nama_yayasan',
        'alamat',
        'no_telp',
    ];

    public function sekolahs()
    {
        return $this->hasMany(Sekolah::class);
    }
}
