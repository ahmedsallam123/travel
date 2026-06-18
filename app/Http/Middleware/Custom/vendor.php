<?php

namespace App\Http\Middleware\Custom;

use Closure;
use Illuminate\Support\Facades\Auth;

class vendor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (Auth::guard('vendor')->check()){
            if (Auth::guard('vendor')->user()->status == 0) {
                Auth::guard('vendor')->logout();
                toastr()->error(trns('account_disabled'));
                return redirect()->route('vendor.login');
            }
            if ($request=='login'){
                return redirect()->route('vendorHome');
            }
            return $next($request);
        }
        return redirect()->route('vendor.login');
    }
}
