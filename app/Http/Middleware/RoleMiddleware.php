<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (!auth()->check()) {
            abort(403, 'Не авторизован');
        }
        $userRole = auth()->user()->role_id;
        $roleId = match($role) {
            'admin' => 3,
            'seller' => 2,
            'user' => 1,
            default => null
        };
        
        if ($userRole !== $roleId) {
            abort(403, 'Нет доступа. Требуется роль: ' . $role);
        }
        
        return $next($request);
    }
}