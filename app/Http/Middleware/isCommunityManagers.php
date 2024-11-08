<?php 

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class isCommunityManagers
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
        
        if ($check->isCommunityManager()) {
            return $next($request); // Jika sesuai, lanjutkan request
        }
        
        abort(404, 'PAGE NOT FOUND, KARNA NGANA BUKANG MANAGERS BAMPUKI');
    }
}
