<?php

namespace App\Http\Middleware;

use Closure;

class BackendCheck
{
    /**
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if ($request->user() && ($request->user()->canAccessBackend())) {
            return $next($request);
        }

        return redirect()->route('login')->withFlashDanger(__('You do not have access to do that.'));
    }
}
