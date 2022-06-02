<?php

namespace App\Http\Middleware;

use Closure;

class FacilitatorMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next, $guard='facilitator')

    {

      if (!auth()->guard($guard)->check()) {

        return redirect('/facilitator/login');
      }
        return $next($request);
    }
}
