<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (is_null($user)) {
            return redirect()->route('login');
        }

        if ($user->role !== $role || ! $user->is_active) {
            abort(403, 'Доступ запрещён: раздел только для роли ' . $role . '.');
        }

        return $next($request);
    }
}