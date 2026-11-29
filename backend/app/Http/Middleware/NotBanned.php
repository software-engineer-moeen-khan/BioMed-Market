<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class NotBanned
{
    public function handle(Request $request, Closure $next)
    {
        abort_if($request->user()->banned_at, 403, trim('Your account is banned. '.$request->user()->ban_reason));

        return $next($request);
    }
}
