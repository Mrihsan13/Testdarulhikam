<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Sekolah extends Model
{
    use HasFactory;

    protected $fillable = [
        'yayasan_id',
        'nama_sekolah',
        'alamat',
        'no_telp',
    ];

    public function yayasan()
    {
        return $this->belongsTo(Yayasan::class);
    }
}
