<?php

namespace App\Services\vendor;

use App\Models\Vendor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendOtp;
use Exception;
use Illuminate\Support\Facades\Hash;
use PragmaRX\Google2FA\Google2FA;

class AuthService
{
     public function __construct(protected Google2FA $google2fa)
    {
        // Constructor code if needed
    }
    
    public function index()
    {
        if (Auth::guard('vendor')->check() && Auth::guard('vendor')->user()->status == 1) {
            return redirect()->route('vendorHome');
        }
        return view('vendor.auth.login');
    }

    // public function login($request)
    // {

    //     $data = $request->validate(
    //         [
    //             'input' => 'required',
    //             'password' => 'required',

    //         ],
    //         [
    //             'password.required' => 'يرجي ادخال كلمة المرور',
    //         ]
    //     );

    //     $vendor = Vendor::where('username', $data['input'])
    //         ->orWhere('email', $data['input'])
    //         ->first();
    //     if(!$vendor){
    //         return redirect()->back()->withErrors(trns("vendor_not_found"));
    //     }
    //     if ($vendor->status == 0) {
    //         return response()->json(405);
    //     }
    //     $credentials = [];
    //     if ($vendor) {

    //         // if check if input is email or username
    //         if (filter_var($data['input'], FILTER_VALIDATE_EMAIL)) {
    //             $credentials['email'] = $data['input'];
    //         } else {
    //             $credentials['username'] = $data['input'];
    //         }
    //     } else {
    //         $credentials['email'] = $data['input'];
    //     }
    //     $credentials['password'] = $data['password'];

    //     if (Auth::guard('vendor')->attempt($credentials)) {
    //         return redirect()->route('vendorHome');
    //     }
    //     return response()->json(['status' => 405, "message" => $e->getMessage()]);
    //     Log::error('Error in functionX: ' . $e->getMessage(), [
    //         'file' => $e->getFile(),
    //         'line' => $e->getLine(),
    //         'trace' => $e->getTraceAsString()
    //     ]);
    // }

public function login( $request)
{
    
    $data = $request->validate([
        'input' => 'required',
        'password' => 'required',
    ]);
    
    $vendor = Vendor::where('name', $data['input'])
        ->orWhere('email', $data['input'])
        ->first();

    

    if (!$vendor || !Hash::check($data['password'], $vendor->password)) {
        return response()->json(['status' => 401, 'message' => trns('invalid_credentials')]);
    }

    if ($vendor->status == 0) {
        return response()->json(['status' => 405, 'message' => trns('account_disabled')]);
    }

    if ($vendor->twofa_verify == 1) {
        return response()->json([
            'status' => 202,
            'message' => trns('two_fa_required'),
            'user_id' => $vendor->id,
        ]);
    }

    Auth::guard('vendor')->login($vendor);
    return response()->json([
        'status' => 200,
        'message' => trns('login_success'),
        'redirect' => route('vendorHome')
    ]);
}


   public function verify2fa( $request)
{
    $request->validate([
        'twofa_code' => 'required|digits:6',
        'user_id' => 'required|exists:vendors,id',
    ]);

    $vendor = Vendor::find($request->user_id);
    $secret = decrypt($vendor->twofa_secret);

    if ($this->google2fa->verifyKey($secret, $request->twofa_code)) {
        Auth::guard('vendor')->login($vendor);
        return response()->json([
            'status' => 200,
            'message' => trns('two_fa_success'),
            'redirect' => route('vendorHome')
        ]);
    }

    return response()->json([
        'status' => 401,
        'message' => trns('Invalid two-factor authentication code.')
    ]);
}

    public function logout()
    {
        Auth::guard('vendor')->logout();
        toastr()->info(trns('تم تسجيل الخروج'));
        return redirect('/partner');
    }

    public function showForgetPassword()
    {
        return view('vendor.auth.resetPassword');
    }

    public function ForgetPassword($request)
    {
        $vendor = Vendor::where('email', $request['email'])->first();

        if ($vendor) {
            $otp = rand(1000, 9999);
            $otp_expire_at = now()->addMinutes(3);
            $vendor->otp = $otp;
            $vendor->otp_expire_at = $otp_expire_at;
            $vendor->save();
            Mail::to($vendor->email)->send(new SendOtp($otp, $otp_expire_at));
            return view('vendor.auth.enterOtp', ['vendor' => $vendor, 'email' => $request['email']]);
        } else {
            return redirect()->route('vendor.showForgetPassword')->with('error', trns('email_not_found'));
        }
    }

    public function verifyOtp($request)
    {
        $email = $request['email'];
        $otp = $request['otp'];
        $vendor = Vendor::where('email', $email)->where('otp', $otp)->first();
        if ($vendor) {
            return view('vendor.auth.updatePassword', ['admin' => $vendor, 'email' => $email]);
        } else {
            // return Route::has('admin.showForgetPassword') ? redirect()->route('admin.showForgetPassword') : redirect()->route('admin.showForgetPassword')->with('error', trns('invalid_otp'));
            return view('admin.auth.enterOtp', ['admin' => Vendor::where('email', $email)->first(), 'email' => $request['email'], 'error' => trns('invalid_otp')]);
        }
    }

    public function UpdatePassword($request)
    {
        $password = $request['New_Password'];
        $vendor = Vendor::where('email', $request['email'])->first();
        $vendor->password = Hash::make($password);
        $vendor->save();
        Auth::guard('vendor')->login($vendor);
        return redirect()->route('vendorHome');
    }
}
