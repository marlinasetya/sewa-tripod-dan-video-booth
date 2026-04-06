<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Support\Facades\Auth;

class DashboardRedirectHelper
{
    /**
     * Get the appropriate dashboard route for the authenticated user
     */
    public static function getRoute($absolute = false)
    {
        $user = Auth::user();
        
        if (!$user) {
            return route('user.dashboard', absolute: $absolute);
        }

        return match ($user->role) {
            'admin' => route('admin.dashboard', absolute: $absolute),
            'petugas' => route('petugas.dashboard', absolute: $absolute),
            default => route('user.dashboard', absolute: $absolute),
        };
    }
}
