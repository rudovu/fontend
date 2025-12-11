<?php

// namespace App\Http\Middleware;

// use Closure;
// use Illuminate\Http\Request;
// use Symfony\Component\HttpFoundation\Response;

// class AdminMiddleware
// {
//     /**
//      * Handle an incoming request.
//      *
//      * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
//      */
// public function handle($request, Closure $next)
// {
//     if (!auth()->check()) {
//         return redirect()->route('login');
//     }

//     if (!auth()->user()->isAdmin()) {
//         return redirect('/')->with('error', 'Bạn không có quyền truy cập admin.');
//     }

//     return $next($request);
// }

// }

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // <-- import User để IDE hiểu isAdmin()

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Nếu chưa đăng nhập → chuyển đến trang login
        if (!$user) {
            return redirect()->route('login');
        }

        // Nếu user không phải admin → chuyển về home
        if (!$user->isAdmin()) {
            return redirect('/')->with('error', 'Bạn không có quyền truy cập admin.');
        }

        return $next($request);
    }
}

