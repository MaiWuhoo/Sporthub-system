<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class isSportEnthusiasts
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $check = $request->user();

        if ($check->isSportEnthusiast()) {
            return $next($request); //If appropriate, proceed with the request.

        }

        abort(404, 'PAGE NOT FOUND');
    }
}
