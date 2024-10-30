<?php

namespace App\Http\Middleware;

use Closure;

class isUser
{
    /**
     * Handle an incoming request.
     *
     *@param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        // Cek jika yang login USER
        if($request->user()->isUser()){
            return $next($request); // Jika sesuai, lanjutkan request
        }
        // Jika bukan tampilkan ini
        abort(404, 'PAGE NOT FOUND');
    }
}