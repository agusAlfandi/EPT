<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\SearchRequest;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UpdateUserRequest;

class UserController extends Controller
{
    public function index(SearchRequest $request)
    {
        $validated = $request->validated();
        $keyword = $validated['nama'] ?? '';
        // $jenisKelamin = $validated['jenis_kelamin'] ?? '';
        $query = User::query();
        // $query->where('id', auth()->id());

        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('name', 'like', '%' . $keyword . '%')
                  ->orWhere('username', 'like', '%' . $keyword . '%')
                  ->orWhere('email', 'like', '%' . $keyword . '%');
            });
        }
        // if ($jenisKelamin) {
        //     $query->where('jenis_kelamin', $jenisKelamin);
        // }

        $users = $query->orderBy('updated_at', 'desc')->paginate(20);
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
        $user->delete();

        return redirect()->route('user.index')->with('success', 'User deleted successfully.');
    }
}
