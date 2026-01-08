<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleManager
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Jika user belum login, biarkan Laravel menangani via middleware auth bawaan
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // Cek apakah role user sama dengan yang diminta di route
        if ($request->user()->role !== $role) {
            // Jika user adalah admin tapi mencoba akses route siswa, lempar ke /admin
            // Jika user adalah siswa tapi mencoba akses route admin, lempar ke /dashboard
            return redirect()->to($request->user()->role == 'admin' ? '/admin' : '/dashboard');
        }

        return $next($request);
    }
}