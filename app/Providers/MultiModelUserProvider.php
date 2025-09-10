<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Admin;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;

class MultiModelUserProvider extends EloquentUserProvider
{
    public function retrieveByCredentials(array $credentials)
    {
        if (empty($credentials) || (count($credentials) === 1 && array_key_exists('password', $credentials))) {
            return;
        }

        // Try to find admin first
        $admin = Admin::where('username', $credentials['username'])->first();
        if ($admin) {
            return $admin;
        }

        // Then try to find user
        $user = User::where('username', $credentials['username'])->first();
        if ($user) {
            return $user;
        }

        return null;
    }

    public function validateCredentials(Authenticatable $user, array $credentials)
    {
        return password_verify($credentials['password'], $user->password);
    }
}
