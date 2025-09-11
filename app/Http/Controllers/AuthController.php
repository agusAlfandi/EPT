<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\AuthLoginRequest;
use App\Http\Requests\AuthRegisterRequest;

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
            return redirect()->route('pendaftaran');
        }

        return back()->withErrors([
            'status' => 'The provided credentials do not match our records.',
        ])->onlyInput('username');
    }

    public function register(AuthRegisterRequest $request)
    {
        $credentials = $request->validated();
        $user = User::create([
            'name' => $credentials['name'],
            'username' => $credentials['username'],
            'password' => Hash::make($credentials['password']),
        ]);

        // Assign peserta role automatically
        $user->assignRole('peserta');

        Auth::login($user);

        return redirect()->route('pendaftaran');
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
