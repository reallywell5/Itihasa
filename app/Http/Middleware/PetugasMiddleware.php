<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PetugasMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        abort_if(! $user || $user->role !== 'staff', 403, 'UNAUTHORIZED ACCESS.');

        return $next($request);
    }
}
