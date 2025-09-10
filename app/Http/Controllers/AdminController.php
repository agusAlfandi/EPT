<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use App\Http\Requests\SearchRequest;

class AdminController extends Controller
{
    public function index(SearchRequest $request)
    {
        $validated = $request->validated();
        $keyword = $validated['nama'] ?? '';
        $jenisKelamin = $validated['jenis_kelamin'] ?? '';
        $query = Pendaftaran::query();

        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('nama', 'like', '%' . $keyword . '%')
                  ->orWhere('tempat_lahir', 'like', '%' . $keyword . '%')
                  ->orWhere('tanggal_lahir', 'like', '%' . $keyword . '%')
                  ->orWhere('alamat', 'like', '%' . $keyword . '%')
                  ->orWhere('no_telepon', 'like', '%' . $keyword . '%')
                  ->orWhere('asal_sekolah', 'like', '%' . $keyword . '%')
                  ->orWhere('program_studi', 'like', '%' . $keyword . '%')
                  ->orWhere('email', 'like', '%' . $keyword . '%');
            });
        }
        if ($jenisKelamin) {
            $query->where('jenis_kelamin', $jenisKelamin);
        }

        $pendaftarans = $query->orderBy('updated_at', 'desc')->paginate(20);
        return view('admin.pendaftaran', compact('pendaftarans'));
    }
}
