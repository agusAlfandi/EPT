<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\ListPeserta;
use Illuminate\Http\Request;
use App\Http\Requests\SearchRequest;
use Illuminate\Support\Facades\Auth;

class JadwalPesertaController extends Controller
{
     public function index(SearchRequest $request)
    {
        // $validated = $request->validated();
         // Terima parameter Webix (start/count) atau page/per_page
        $perPage = (int) $request->input('count', $request->input('per_page', 25));
        $start = $request->input('start', null);

        if ($start !== null) {
            $page = (int) floor($start / max(1, $perPage)) + 1;
        } else {
            $page = (int) $request->input('page', 1);
        }

        $user = Auth::user();
        $list = ListPeserta::where('peserta_id', $user->id)->pluck('jadwal_id')->toArray();
        // dd($list);

        $query = Jadwal::query();

        if ($request->filled('judul_jadwal')) {
            $query->where('judul_jadwal', 'like', '%' . $request->input('judul_jadwal') . '%');
        }

        if ($request->filled('tgl_awal')) {
            $query->where('tgl_awal', 'like', '%' . $request->input('tgl_awal') . '%');
        }

         if ($request->filled('tgl_akhir')) {
            $query->where('tgl_akhir', 'like', '%' . $request->input('tgl_akhir') . '%');
        }

        if ($request->filled('lokasi')) {
            $query->where('lokasi', 'like', '%' . $request->input('lokasi') . '%');
        }

        if ($request->filled('keterangan')) {
            $query->where('keterangan', 'like', '%' . $request->input('keterangan') . '%');
        }

    $jadwals = $query->whereIn('id', $list)->orderBy('updated_at', 'desc')->orderBy('id', 'desc')->paginate(20);

         // Return JSON for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'data' => $jadwals->items(),
                'current_page' => $jadwals->currentPage(),
                'total' => $jadwals->total(),
                'per_page' => $jadwals->perPage(),
                'last_page' => $jadwals->lastPage()
            ]);
        }

        return view('peserta.jadwal.jadwal', compact('jadwals'));
    }
}
