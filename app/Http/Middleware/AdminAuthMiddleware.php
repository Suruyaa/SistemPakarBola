<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->has('admin_user_id')) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['detail' => 'Autentikasi admin diperlukan.'], 401);
            }

            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
