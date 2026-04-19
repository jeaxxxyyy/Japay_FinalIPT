<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DebugInertiaResponse
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if ($request->path() === 'products' && $request->isMethod('get')) {
            // Log the response data
            \Log::info('Products response headers:', [
                'Content-Type' => $response->headers->get('Content-Type'),
            ]);
        }

        return $response;
    }
}
