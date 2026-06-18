<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenBlacklistedException;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Http\Middleware\BaseMiddleware;

class OptionalAuthMiddleware extends BaseMiddleware
{
    public function handle(Request $request, Closure $next)
    {

        try {
            if ($request->bearerToken()) {
                // Attempt to authenticate the user
                $user = JWTAuth::parseToken()->authenticate();

                if ($user) {
                    Auth::setUser($user);
                }
            }
        } catch (\Exception $e) {
            if ($e instanceof TokenInvalidException) {
                return response()->json(['msg' => 'Token is Invalid', 'status' => 403 , 'code' => 403]);
            } else if ($e instanceof TokenExpiredException) {
                return response()->json(['msg' => 'Token is Expired', 'status' => 408 , 'code' => 408]);
            } else {
                return response()->json(['msg' => 'Authorization Token not found', 'status' => 401 , 'code' => 401]);
            }
        }

        return $next($request);
    }
}


