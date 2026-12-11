<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika belum login, arahkan ke halaman login admin
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        // Jika login tetapi bukan admin, tolak akses
       if (!Auth::user()->is_admin) {
    abort(403);
}

return $next($request);
    }
}
