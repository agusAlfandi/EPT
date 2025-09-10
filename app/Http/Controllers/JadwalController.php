<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\SearchRequest;
use App\Http\Requests\StoreJadwalRequest;
use App\Http\Requests\UpdateJadwalRequest;

class JadwalController extends Controller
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
