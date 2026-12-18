<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!session()->has('user_role')) {
            return redirect()->route('login')->withErrors('Vui lòng đăng nhập để tiếp tục!');
        }

        if (session('user_role') !== $role) {
            return session('user_role') === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('student.dang-ky.index');
        }

        return $next($request);
    }
}