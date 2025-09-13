<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\AuthLoginRequest;
use App\Http\Requests\AuthRegisterRequest;
use App\Models\Pendaftaran;

class AuthController extends Controller
{
    public function login(AuthLoginRequest $request)
    {
        $credentials = $request->validated();

        // Try admin login first (admin guard)
        if (Auth::guard('admin')->attempt(['username' => $credentials['username'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            return redirect()->route('admin.pendaftaran');
        }

        // Try user login (web guard)
        if (Auth::guard('web')->attempt(['username' => $credentials['username'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            return redirect()->route('profile');
        }

        return back()->withErrors([
            'status' => 'The provided credentials do not match our records.',
        ])->onlyInput('username');
    }

    public function register(Request $request)
    {
        // dd($request->all());
        $uuid = \Illuminate\Support\Str::uuid()->toString();
        $user = User::create([
            'uuid' => $uuid,
            'name' => $request['name'],
            'username' => $request['username'],
            'password' => Hash::make($request['password']),
        ]);

        Pendaftaran::create([
            'user_id' => $user->id, // harus integer
            'uuid' => $uuid,        // relasi UUID
            'name' => $request['name'],
            'tempat_lahir' => $request['tempat_lahir'] ?? '',
            'tanggal_lahir' => $request['tanggal_lahir'] ?? now(),
            'jenis_kelamin' => $request['jenis_kelamin'] ?? '',
            'alamat' => $request['alamat'] ?? '',
            'no_telepon' => $request['no_telepon'] ?? '',
            'instansi' => $request['instansi'] ?? '',
            'email' => $request['email'] ?? '',
            'kategori' => $request['kategori'] ?? '',
            'program_studi' => $request['program_studi'] ?? '',
            'nim' => $request['nim'] ?? '',
            'kelas' => $request['kelas'] ?? '',
        ]);

        // Assign peserta role automatically
        $user->assignRole('peserta');

        Auth::login($user);

        return redirect()->route('profile');
    }

    public function logout(Request $request)
    {
        // Logout from both guards
        Auth::guard('web')->logout();
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
