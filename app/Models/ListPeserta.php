<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListPeserta extends Model
{
    /** @use HasFactory<\Database\Factories\ListPesertaFactory> */
    use HasFactory;

    protected $table = 'jadwal_listpeserta'; // atau nama tabel yang benar

    protected $fillable = [
        'uuid',
        'jadwal_id',
        'peserta_id',
    ];

    public function jadwals()
    {
        return $this->belongsToMany(Jadwal::class, 'jadwal_listpeserta', 'list_peserta_id', 'jadwal_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'peserta_id', 'id');
    }
}
