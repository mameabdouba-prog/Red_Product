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
        // Pour toutes les routes API, ne pas rediriger
        if ($request->is('api/*')) {
            return null;
        }

        // Pour les routes web classiques, redirection vers login
        return route('login');
    }
}
