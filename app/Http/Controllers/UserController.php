<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\SearchRequest;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\UserRequest;

class UserController extends Controller
{
    public function index(Request $request)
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

        $user = User::query();

        if ($request->filled('name')) {
            $user->where('name', 'like', '%' . $request->input('name') . '%');
        }

        if ($request->filled('username')) {
            $user->where('username', 'like', '%' . $request->input('username') . '%');
        }

        if ($request->filled('email')) {
            $user->where('email', 'like', '%' . $request->input('email') . '%');
        }

        if ($request->filled('created_at')) {
            $user->whereDate('created_at', 'like', '%' . $request->input('created_at') . '%');
        }

        $users = $user->orderBy('updated_at', 'desc')->orderBy('id', 'desc')->paginate(20);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'data' => $users->items(),
                'current_page' => $users->currentPage(),
                'total' => $users->total(),
                'per_page' => $users->perPage(),
                'last_page' => $users->lastPage()
            ]);
        }
        // Log::info($users);
        return view('user.user', compact('users'));
    }

    public function store(UserStoreRequest $request)
    {
        $credentials = $request->validated();
        // Log::info($credentials);
        try {
            // Simulate an error for demonstration purposes
            // throw new \Exception('Simulated exception');
            // $credentials['user_id'] = auth()->id();
            $credentials['uuid'] = Str::uuid()->toString();
            $user = User::create($credentials);
            $user->assignRole('peserta');
        } catch (\Exception $e) {
            // Log::error('Error creating User: ' . $e->getMessage());
            return redirect()->route('user.index')->with('error', 'Failed to create User. Please try again.');
        }
        // User::create($credentials);

        return redirect()->route('user.index')->with('success', 'User created successfully.');
    }

    public function edit($uuid)
    {
        $user = User::where('uuid', $uuid)->firstOrFail();
        return view('user.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, $uuid)
    {
        $credentials = $request->validated();
        // Log::info('Validated data: ', $credentials);

        $user = User::where('uuid', $uuid)->firstOrFail();

        // Jika peserta (web guard), hanya boleh update data sendiri
        if (auth('web')->check() && auth('web')->id() !== $user->id) {
            return redirect()->back()->with('error', 'Anda tidak boleh mengubah data user lain.');
        }

        // Jangan update password jika kosong
        if (empty($credentials['password'])) {
            unset($credentials['password']);
        } else {
            $credentials['password'] = bcrypt($credentials['password']);
        }

        try {
            $user->update($credentials);
            $user->syncRoles(['peserta']); // Pastikan selalu peserta
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update User. Please try again.');
        }

        // Redirect sesuai guard
        if (auth('web')->check()) {
            return redirect()->route('profile')->with('success', 'User updated successfully.');
        }
        return redirect()->route('user.index')->with('success', 'User updated successfully.');
    }

    public function destroy($uuid)
    {
        $user = User::where('uuid', $uuid)->firstOrFail();
        // Hapus relasi user di tabel pivot jadwal_peserta (atau list_peserta)
        if (method_exists($user, 'jadwals')) {
            $user->jadwals()->detach();
        }
        // Jika ada relasi lain, tambahkan di sini
        $user->delete();

        return redirect()->route('user.index')->with('success', 'User deleted successfully.');
    }

    public function status() {
        $users = User::select('uuid','is_active')->whereRoleIs('peserta')->get();
        return response()->json($users);
    }

    public function toggleStatus(Request $request, $uuid)
    {
        $request->validate([
            'is_active' => 'required|boolean'
        ]);

        $user = User::where('uuid', $uuid)->firstOrFail();
        
        // Update status user
        $user->is_active = $request->is_active;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Status user berhasil diupdate',
            'user' => [
                'uuid' => $user->uuid,
                'name' => $user->name,
                'is_active' => $user->is_active
            ]
        ]);
    }
}
