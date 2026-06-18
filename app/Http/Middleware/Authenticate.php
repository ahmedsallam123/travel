<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Request;

class Authenticate extends Middleware
{
    
    protected function redirectTo($request)
    {
        if (!$request->expectsJson()) {
//            if(Request::is('admin/*') || Request::is('admin'))
//                return route('admin.login');
//            else{
                toastInfo('يرجي تسجيل الدخول');
                return route('admin.login');
//            }
        }
    }
}
