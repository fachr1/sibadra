<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureKapusKtu
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403, 'Akses ditolak.');
        }

        $allowedRoles = ['Kepala Puskesmas', 'Klaster 1'];
        $userRole = strtolower(trim((string) $user->role));

        if (! in_array($userRole, $allowedRoles, true)) {
            abort(403, 'Akses ditolak. Hanya Kepala Puskesmas dan Klaster 1.');
        }

        return $next($request);
    }
}
