<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pendaftaran;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\SearchRequest;
use App\Http\Requests\StorePendaftaranRequest;
use App\Http\Requests\UpdatePendaftaranRequest;

class AdminController extends Controller
{
    public function index(SearchRequest $request)
    {
         // Terima parameter Webix (start/count) atau page/per_page
        $perPage = (int) $request->input('count', $request->input('per_page', 25));
        $start = $request->input('start', null);

        if ($start !== null) {
            $page = (int) floor($start / max(1, $perPage)) + 1;
        } else {
            $page = (int) $request->input('page', 1);
        }

    $pendaftaran = Pendaftaran::with('user');

        if ($request->filled('name')) {
            $pendaftaran->where('name', 'like', '%' . $request->input('name') . '%');
        }

        if ($request->filled('tempat_lahir')) {
            $pendaftaran->where('tempat_lahir', 'like', '%' . $request->input('tempat_lahir') . '%');
        }

        if ($request->filled('tanggal_lahir')) {
            $pendaftaran->where('tanggal_lahir', 'like', '%' . $request->input('tanggal_lahir') . '%');
        }

        if ($request->filled('jenis_kelamin')) {
            $jk = strtoupper($request->input('jenis_kelamin')); // Convert to uppercase
            $pendaftaran->where('jenis_kelamin', $jk);
        }

        if ($request->filled('alamat')) {
            $pendaftaran->where('alamat', 'like', '%' . $request->input('alamat') . '%');
        }

        if ($request->filled('no_telepon')) {
            $pendaftaran->where('no_telepon', 'like', '%' . $request->input('no_telepon') . '%');
        }

        // if ($request->filled('instansi')) {
        //     $pendaftaran->where('instansi', 'like', '%' . $request->input('instansi') . '%');
        // }

        if ($request->filled('email')) {
            $pendaftaran->where('email', 'like', '%' . $request->input('email') . '%');
        }

        // if ($request->filled('kategori')) {
        //     $pendaftaran->where('kategori', 'like', '%' . $request->input('kategori') . '%');
        // }

        // if ($request->filled('program_studi')) {
        //     $pendaftaran->where('program_studi', 'like', '%' . $request->input('program_studi') . '%');
        // }

        // if ($request->filled('nim')) {
        //     $pendaftaran->where('nim', 'like', '%' . $request->input('nim') . '%');
        // }

        // if ($request->filled('kelas')) {
        //     $pendaftaran->where('kelas', 'like', '%' . $request->input('kelas') . '%');
        // }

        $pendaftarans = $pendaftaran->orderBy('updated_at', 'desc')->orderBy('id', 'desc')
                        ->paginate($perPage, ['*'], 'page', $page);

        // Return JSON for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'data' => $pendaftarans->items(),
                'current_page' => $pendaftarans->currentPage(),
                'total' => $pendaftarans->total(),
                'per_page' => $pendaftarans->perPage(),
                'last_page' => $pendaftarans->lastPage()
            ]);
        }

        return view('admin.pendaftaran', compact('pendaftarans'));
    }

    public function store(StorePendaftaranRequest $request)
    {
        $credentials = $request->validated();
        // Log::info($credentials);
        try {
            // Simulate an error for demonstration purposes
            // throw new \Exception('Simulated exception');
            $credentials['uuid'] = Str::uuid()->toString();
            Pendaftaran::create($credentials);
        } catch (\Exception $e) {
            // Log::error('Error creating Pendaftaran: ' . $e->getMessage());
            return redirect()->route('admin.pendaftaran')->with('error', 'Failed to create Pendaftaran. Please try again.');
        }
        // Pendaftaran::create($credentials);

        return redirect()->route('admin.pendaftaran')->with('success', 'Pendaftaran created successfully.');
    }

    public function edit($uuid)
    {
        $pendaftaran = Pendaftaran::where('uuid', $uuid)->firstOrFail();
        return view('admin.edit', compact('pendaftaran'));
    }

    public function update(UpdatePendaftaranRequest $request, $uuid)
    {

        $credentials = $request->validated();

        $pendaftaran = Pendaftaran::where('uuid', $uuid)->firstOrFail();

        try {
            $pendaftaran->update($credentials);
        } catch (\Exception $e) {
            return redirect()->route('admin.pendaftaran')->with('error', 'Failed to update Pendaftaran. Please try again.');
        }

        return redirect()->route('admin.pendaftaran')->with('success', 'Pendaftaran updated successfully.');
    }

    public function destroy($uuid)
    {
        $pendaftaran = Pendaftaran::where('uuid', $uuid)->firstOrFail();
        $pendaftaran->delete();

        return redirect()->route('admin.pendaftaran')->with('success', 'Pendaftaran deleted successfully.');
    }

    //     public function status(Request $request) {
    //     $jadwalUuid = $request->input('jadwal_uuid');

    //     // Jika ada jadwal_uuid, filter user berdasarkan jadwal tersebut
    //     if ($jadwalUuid) {
    //         // Sesuaikan dengan relasi jadwal-user Anda
    //         $users = User::select('users.uuid', 'users.is_active', 'users.name')
    //             ->whereRoleIs('peserta')
    //             ->whereHas('jadwals', function($q) use ($jadwalUuid) {
    //                 $q->where('jadwals.uuid', $jadwalUuid);
    //             })
    //             ->get();
    //     } else {
    //         // Jika tidak ada jadwal_uuid, ambil semua peserta
    //         $users = User::select('uuid','is_active', 'name')->whereRoleIs('peserta')->get();
    //     }

    //     return response()->json($users);
    // }
}
