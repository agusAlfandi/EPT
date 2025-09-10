<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Http\Request;
use App\Http\Requests\SearchRequest;

class JadwalPesertaController extends Controller
{
     public function index(SearchRequest $request)
    {
        $validated = $request->validated();
        $keyword = $validated['nama'] ?? '';
        // $jenisKelamin = $validated['jenis_kelamin'] ?? '';
        $query = Jadwal::query();

        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('nama_kegiatan', 'like', '%' . $keyword . '%')
                  ->orWhere('tanggal', 'like', '%' . $keyword . '%')
                  ->orWhere('lokasi', 'like', '%' . $keyword . '%')
                  ->orWhere('keterangan', 'like', '%' . $keyword . '%');
            });
        }
        // if ($jenisKelamin) {
        //     $query->where('jenis_kelamin', $jenisKelamin);
        // }

        $jadwals = $query->orderBy('updated_at', 'desc')->paginate(20);
        return view('peserta.jadwal.jadwal', compact('jadwals'));
    }
}
