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

        // Attempt login against default guard (web) using users provider
        if (Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();

            $user = Auth::user();
            // Redirect by role (Spatie)
            if ($user->hasRole('Admin')) {
                return redirect()->route('admin.pendaftaran');
            }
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
            'username' => $credentials['username'],
            'password' => Hash::make($credentials['password']),
        ]);

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
