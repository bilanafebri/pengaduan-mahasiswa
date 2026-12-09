<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $fillable = [
        'nama_pelapor',
        'judul_pengaduan',
        'isi_pengaduan',
        'kategori',
        'foto_bukti',
        'status',
        'tanggapan',
    ];
}
