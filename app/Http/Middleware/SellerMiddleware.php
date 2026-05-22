<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SellerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || auth()->user()->role->name === 'user') {
            abort(403, 'Только для продавцов');
        }
        return $next($request);
    }
}