<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;

use App\Models\User;
use App\Models\Jadwal;
use App\Models\ListPeserta;
use Illuminate\Http\Request;

class ListPesertaController extends Controller
{
    public function index(Request $request, $uuid) {
        $jadwal = Jadwal::where('uuid', $uuid)->firstOrFail();
        $List = ListPeserta::with('user')->where('jadwal_id', $jadwal->id)->paginate(20);

         // Terima parameter Webix (start/count) atau page/per_page
        $perPage = (int) $request->input('count', $request->input('per_page', 25));
        $start = $request->input('start', null);

        if ($start !== null) {
            $page = (int) floor($start / max(1, $perPage)) + 1;
        } else {
            $page = (int) $request->input('page', 1);
        }

        // Map ListPeserta to include uuid from pivot for Webix datatable
        $List->getCollection()->transform(function($item) {
            $item->uuid = $item->uuid; // ListPeserta's uuid
            $item->jadwal_uuid = optional($item->jadwal)->uuid ?? null;
            $item->peserta_uuid = optional($item->user)->uuid ?? null;
            return $item;
        });
        return view('admin.list-peserta.list', compact('List', 'jadwal'));
    }

    public function getUsers(Request $request)
    {
        $jadwal = null;
        if ($request->has('jadwal_uuid')) {
            $jadwal = Jadwal::where('uuid', $request->jadwal_uuid)->first();
        }
        if ($jadwal) {
            $pesertaIds = ListPeserta::where('jadwal_id', $jadwal->id)->pluck('peserta_id')->toArray();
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
