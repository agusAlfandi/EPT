<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    /** @use HasFactory<\Database\Factories\JadwalFactory> */
    use HasFactory;

    protected $fillable = [
        'uuid',
        'judul_jadwal',
        'tgl_awal',
        'tgl_akhir',
        'lokasi',
        'keterangan',
    ];

    public function pesertas()
    {
        return $this->belongsToMany(User::class, 'jadwal_listpeserta', 'jadwal_id', 'peserta_id');
    }
    public function listPesertas()
    {
        return $this->hasMany(ListPeserta::class, 'jadwal_id');
    }
}
