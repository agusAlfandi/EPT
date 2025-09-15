<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

use App\Models\User;
use App\Models\Jadwal;
use App\Models\ListPeserta;
use Illuminate\Http\Request;

class ListPesertaController extends Controller
{
    public function index(Request $request, $uuid) {
        $jadwal = Jadwal::where('uuid', $uuid)->firstOrFail();
        // dd($jadwal);

        // Terima parameter Webix (start/count) atau page/per_page
        $perPage = (int) $request->input('count', $request->input('per_page', 25));
        $start = $request->input('start', null);

        if ($start !== null) {
            $page = (int) floor($start / max(1, $perPage)) + 1;
        } else {
            $page = (int) $request->input('page', 1);
        }

        $list = ListPeserta::query();

        if ($request->filled('name')) {
            $list->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->input('name') . '%');
            });
        }

        if ($request->filled('username')) {
            $list->whereHas('user', function($q) use ($request) {
                $q->where('username', 'like', '%' . $request->input('username') . '%');
            });
        }

            if ($request->filled('email')) {
                $list->whereHas('user', function($q) use ($request) {
                    $q->where('email', 'like', '%' . $request->input('email') . '%');
                });
            }

        $List = $list->with('user')
        ->where('jadwal_id', $jadwal->id)
        ->orderBy('created_at', 'desc')
        ->orderBy('id', 'desc')
        ->paginate(20);

        // Map ListPeserta to include uuid from pivot for Webix datatable
        $List->getCollection()->transform(function($item) {
            $item->uuid = $item->uuid; // ListPeserta's uuid
            $item->jadwal_uuid = optional($item->jadwal)->uuid ?? null;
            $item->peserta_uuid = optional($item->user)->uuid ?? null;
            // Tambahkan field user ke root agar Webix bisa filter dan render
            $item->name = optional($item->user)->name ?? '';
            $item->username = optional($item->user)->username ?? '';
            $item->email = optional($item->user)->email ?? '';
            return $item;
        });


        // Return JSON for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'data' => $List->items(),
                'current_page' => $List->currentPage(),
                'total' => $List->total(),
                'per_page' => $List->perPage(),
                'last_page' => $List->lastPage()
            ]);
        }
        return view('admin.list-peserta.list', compact('List', 'jadwal'));
    }

    public function getUsers(Request $request)
    {
        Log::info('getUsers called with params:', $request->all());
        
        $jadwal = null;
        if ($request->has('jadwal_uuid')) {
            $jadwal = Jadwal::where('uuid', $request->jadwal_uuid)->first();
            Log::info('Found jadwal:', ['jadwal_id' => $jadwal ? $jadwal->id : null]);
        }
        
        if ($jadwal) {
            $pesertaIds = ListPeserta::where('jadwal_id', $jadwal->id)->pluck('peserta_id')->toArray();
            Log::info('Registered peserta IDs:', $pesertaIds);
            $users = User::whereNotIn('id', $pesertaIds)->get();
        } else {
            $users = User::all();
        }
        
        // Return only uuid, name, username
        $result = $users->map(function($u) {
            return [
                'uuid' => $u->uuid,
                'name' => $u->name,
                'username' => $u->username
            ];
        });
        
        Log::info('Returning users count:', ['count' => $result->count()]);
        return response()->json($result);
    }

    public function addPeserta(Request $request, $uuid)
    {
        $jadwal = Jadwal::where('uuid', $uuid)->firstOrFail();
        $peserta = User::where('uuid', $request->peserta_uuid)->firstOrFail();
        ListPeserta::create([
            'uuid' => (string) Str::uuid(),
            'jadwal_id' => $jadwal->id,
            'peserta_id' => $peserta->id,
        ]);
    return response()->json(['success' => true, 'message' => 'Peserta berhasil ditambahkan.']);
    }

    public function destroy($uuid)
    {
        ListPeserta::where('uuid', $uuid)->delete();
        return redirect()->back()->with('success', 'Peserta berhasil dihapus dari jadwal.');
    }
}
