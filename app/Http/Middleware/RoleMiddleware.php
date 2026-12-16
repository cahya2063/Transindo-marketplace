<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        //Parameter $role digunakan untuk menentukan role yang diperbolehkan mengakses route.
        string $role
    ): Response {

        // Periksa apakah user memiliki role yang sesuai
        if (!$request->user() ||
            $request->user()->role !== $role) {

            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
