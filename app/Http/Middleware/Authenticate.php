<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if (
            $request->expectsJson()
            || $request->ajax()
            || $request->is('notifikasi/unread-count', 'notifikasi/latest', 'laporan/statistik')
        ) {
            return null;
        }

        return route('login');
    }
}
