<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class JwtGuest
{
    public function handle(Request $request, Closure $next)
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
            if ($user) {
                return redirect('/products');
            }
        } catch (\Exception $e) {
            // Токен невалиден или отсутствует — пропускаем дальше
        }
        return $next($request);
    }
}

