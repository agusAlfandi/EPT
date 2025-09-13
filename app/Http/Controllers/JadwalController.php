<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchJadwalRequest;
use App\Models\Jadwal;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\SearchRequest;
use App\Http\Requests\StoreJadwalRequest;
use App\Http\Requests\UpdateJadwalRequest;

class JadwalController extends Controller
{
    public function index(SearchJadwalRequest $request)
    {
         // Terima parameter Webix (start/count) atau page/per_page
        $perPage = (int) $request->input('count', $request->input('per_page', 25));
        $start = $request->input('start', null);

        if ($start !== null) {
            $page = (int) floor($start / max(1, $perPage)) + 1;
        } else {
            $page = (int) $request->input('page', 1);
        }

        $jadwal = Jadwal::query();

        if ($request->filled('judul_jadwal')) {
            $jadwal->where('judul_jadwal', 'like', '%' . $request->input('judul_jadwal') . '%');
        }

        if ($request->filled('tgl_awal')) {
            $jadwal->where('tgl_awal', 'like', '%' . $request->input('tgl_awal') . '%');
        }

         if ($request->filled('tgl_akhir')) {
            $jadwal->where('tgl_akhir', 'like', '%' . $request->input('tgl_akhir') . '%');
        }

        if ($request->filled('lokasi')) {
            $jadwal->where('lokasi', 'like', '%' . $request->input('lokasi') . '%');
        }

        if ($request->filled('keterangan')) {
            $jadwal->where('keterangan', 'like', '%' . $request->input('keterangan') . '%');
        }

        $jadwals = $jadwal->orderBy('updated_at', 'desc')->orderBy('id', 'desc')
                        ->paginate($perPage, ['*'], 'page', $page);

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

        return view('admin.jadwal.jadwal', compact('jadwals'));
    }
    public function store(StoreJadwalRequest $request)
    {
        $credentials = $request->validated();
        // dd($credentials);
        try {

            $credentials['uuid'] = Str::uuid()->toString();
            Jadwal::create($credentials);
        } catch (\Exception $e) {
            // Log::error('Error creating Pendaftaran: ' . $e->getMessage());
            return redirect()->route('jadwal.admin')->with('error', 'Failed to create Jadwal. Please try again.');
        }
        // Pendaftaran::create($credentials);

        return redirect()->route('jadwal.admin')->with('success', 'Jadwal created successfully.');
    }

    public function edit($uuid)
    {
        $jadwal = Jadwal::where('uuid', $uuid)->firstOrFail();
        return view('admin.jadwal.edit', compact('jadwal'));
    }

    public function update(UpdateJadwalRequest $request, $uuid)
    {
        // Log::info('Update method called with UUID: ' . $uuid);
        // Log::info('Request data: ', $request->all());

        $credentials = $request->validated();
        // Log::info('Validated data: ', $credentials);

        $jadwal = Jadwal::where('uuid', $uuid)->firstOrFail();
        // Log::info('Found jadwal: ', $jadwal->toArray());

        try {
            // Simulate an error for demonstration purposes
            // throw new \Exception('Simulated exception');
            $jadwal->update($credentials);
            // Log::info('Update successful');
        } catch (\Exception $e) {
            // Log::error('Error updating Jadwal: ' . $e->getMessage());
            return redirect()->route('jadwal.admin')->with('error', 'Failed to update Jadwal. Please try again.');
        }
        // $jadwal->update($credentials);

        return redirect()->route('jadwal.admin')->with('success', 'Jadwal updated successfully.');
    }

    public function destroy($uuid)
    {
        $jadwal = Jadwal::where('uuid', $uuid)->firstOrFail();
        $jadwal->delete();

        return redirect()->route('jadwal.admin')->with('success', 'Jadwal deleted successfully.');
    }
}
