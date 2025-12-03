<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogCatching
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        Log::debug('message : ', [
            'url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'test' => $request->getClientIp(),
            'method' => $request->method(),
            'token' => $request->bearerToken(),
        ]);
        Log::debug('The route '. str(request()->route()->uri()) .' has been failed : '. str(request()->route()->getActionName()));
        return $next($request);
    }
}
