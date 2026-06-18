<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\checkLoyaltyPointsRequest;
use App\Http\Requests\Api\CheckOtpRequest;
use App\Http\Requests\Api\checkPhoneRequest;
use App\Http\Requests\Api\ForgetPasswordRequest;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\loginWithAppleRequest;
use App\Http\Requests\Api\LogoutRequest;
use App\Http\Requests\Api\RegisterRequest;
use App\Http\Requests\Api\RegisterWithGoogleRequest;
use App\Http\Requests\Api\ResetPasswordRequest;
use App\Http\Requests\Api\updatePasswordRequest;
use App\Http\Requests\Api\updateProfileRequest;
use App\Http\Requests\Api\ValidateOtpRequest;
use App\Services\Api\AuthService as ObjService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(protected ObjService $service)
    {


    }


    public function loginWithGoogle(RegisterWithGoogleRequest $request)
    {
        return $this->service->loginWithGoogle($request);

    }


    public function loginWithApple(loginWithAppleRequest $request)
    {
        return $this->service->loginWithApple($request);

    }





    public function register(RegisterRequest $request)
    {
        return $this->service->register($request->all());
    }

    public function login(LoginRequest $request)
    {
        return $this->service->login($request);
    }

    public function forgetPassword(ForgetPasswordRequest $request): JsonResponse
    {
        return $this->service->forgetPassword($request);
    }

    public function checkOtp(CheckOtpRequest $request): JsonResponse
    {
        return $this->service->checkOtp($request);
    }


    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        return $this->service->resetPassword($request);
    }

    public function logout(LogoutRequest $request)
    {
        return $this->service->logout($request);
    }

    public function validateOtp(ValidateOtpRequest $request)
    {
        return $this->service->validateOtp($request);

    }

    public function userDate()
    {
        return $this->service->userDate();

    }

    public function checkLoyaltyPoints(checkLoyaltyPointsRequest $request)
    {
        return $this->service->checkLoyaltyPoints($request);

    }

    public function updateProfile(updateProfileRequest $request)
    {
        return $this->service->updateProfile($request->validated());


    }

    public function updatePassword(updatePasswordRequest $request)
    {
            return $this->service->updatePassword($request->validated());

    }

    public function deleteAccount()
    {
        return $this->service->deleteAccount();
    }

 



}
