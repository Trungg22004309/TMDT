<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // thêm dòng này


class AdminMiddleware
{
        public function handle($request, Closure $next)
        {
            if (Auth::check() && Auth::user()->phanquyen == 1) {
                return $next($request);
            }
            return redirect()->route('home')->withErrors('Bạn không có quyền truy cập');
        }
    }

