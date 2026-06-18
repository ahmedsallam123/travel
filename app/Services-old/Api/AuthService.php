<?php

namespace App\Services\Api;

use App\Http\Resources\UserResource as ObjResource;
use App\Mail\OtpMail;
use App\Mail\SendOtp;
use App\Models\DeviceToken;
use App\Models\GeneralSetting;
use App\Models\PointHistory;
use App\Models\User as ObjModel;
use App\Models\UserMail;
use App\Services\BaseService;
use App\Traits\FirebaseNotification;
use App\Traits\WhatsAppOtpSender;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Mail;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService extends BaseService
{
    use FirebaseNotification;

    public function __construct(
        ObjModel $model,
        protected DeviceToken $deviceToken,
        protected UserMail $userMail,
        protected GeneralSetting $generalSetting,
        protected PointHistory $pointsHistory,
    ) {
        parent::__construct($model);
    }

    public function userDate()
    {
        $user = auth('api')->user();
        return $this->responseMsg('user data', new ObjResource($user));
    }

    public function loginWithGoogle($data)
    {
        if (!isset($data->token)) {
            return $this->responseMsg('Google token is required', null, 422);
        }

        try {
            $googleUser = $this->getGoogleUser($data->token);

            $result = $this->syncUser($googleUser);
            $user = $result['user'];
            $is_register = $result['is_register'];

            $token = $this->createAuthToken($user);
            $user->bearer_token = 'Bearer ' . $token;


            $deviceToken = [
                'token' => $data->device_token,
                'device_type' => $data->device_type,
                'user_id' => $user->id
            ];

            $this->deviceToken->create($deviceToken);
            return $this->responseMsg(
                $is_register ? 'registered successfully' : 'logged in successfully',
                new ObjResource($user, $is_register),
                200
            );
        } catch (\Exception $e) {
            Log::error('Google Login Failed', [
                'error' => $e->getMessage(),
                'token' => substr($data->token, 0, 10) . '...'
            ]);

            return $this->responseMsg(
                'Invalid or expired token. Please try logging in again.',
                null,
                401
            );
        }
    }


    protected function getGoogleUser($token)
    {
        return Socialite::driver('google')
            ->stateless()
            ->userFromToken($token);
    }


    protected function syncUser($googleUser)
    {
        $phone = $googleUser->user['phoneNumber'] ?? null;

        $phoneId = null; // Phone model removed


        $email = $googleUser->getEmail();
        $user = $this->model->where('email', $email)->first();
        $code = $user ? $user->code : $this->generateCode();
        $is_register = !$user; // True if new user is being created

        $user = $this->model->updateOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName(),
                'google_id' => $googleUser->getId(),
                'image' => $googleUser->getAvatar(),
                'phone' => $phone,
                'code' => $code,
                'status' => 1,
                'password' => bcrypt(Str::random(24)),
            ]
        );

        return [
            'user' => $user,
            'is_register' => $is_register,
        ];
    }

    /**
     * Create Auth Token for User
     */
    protected function createAuthToken($user)
    {


        $user->auth_uuid = Str::uuid();
        $user->save();

        $token = JWTAuth::claims([
            'auth_uuid' => $user->auth_uuid
        ])->fromUser($user);

        return $token;
    }

    public function loginWithApple($request)
    {
        try {
            // Check if email exists
            if (!empty($request['email'])) {
                $user = $this->model->where('email', $request['email'])->first();
                if ($user) {
                    $token = $this->createAuthToken($user);
                    $user->bearer_token = 'Bearer ' . $token;

                    // store device token if provided
                    if (!empty($request['device_token'])) {
                        $deviceToken = [
                            'token' => $request['device_token'],
                            'device_type' => $request['device_type'],
                            'user_id' => $user->id
                        ];

                        $this->deviceToken->create($deviceToken);
                    }

                    return $this->responseMsg(
                        'Logged in successfully',
                        new ObjResource($user),
                        200
                    );
                }
            }

            // Create phone if provided (logic removed as Phone model is deleted)


            // Create email if provided
            if (!empty($request['email'])) {
                $email = $this->userMail->firstOrCreate(
                    ['mail' => $request['email']],
                    ['otp' => $this->generateOtp(), 'otp_expire_at' => now()->addSeconds(180)]
                );
                $request['user_mail_id'] = $email->id;
            }

            // Create new user
            $request['password'] = Hash::make(Str::uuid());
            $request['code'] = $this->generateCode();
            $request['status'] = 1;

            $user = $this->createData($request->except(['device_token', 'device_type', 'phone']));

            // Generate token for the new user
            $token = $this->createAuthToken($user);
            $user->bearer_token = 'Bearer ' . $token;

            // store device token if provided
            if (!empty($request['device_token'])) {
                $deviceToken = [
                    'token' => $request['device_token'],
                    'device_type' => $request['device_type'],
                    'user_id' => $user->id
                ];
                $this->deviceToken->create($deviceToken);
            }
            $is_register = true;

            return $this->responseMsg(
                'registered in successfully',
                new ObjResource($user, $is_register),


                200
            );
        } catch (\Exception $e) {
            Log::error('Apple Login Failed', ['error' => $e->getMessage()]);
            return $this->responseMsg('Failed to login with Apple. Please try again later.', null, 500);
        }
    }


    public function register($data)
    {
        try {
            return $this->sendOtp($data['email']);
        } catch (\Exception $e) {
            return $this->responseMsg('Failed to register. Please try again later.', $e->getMessage(), 422);
        }
    }

    public function login($data): JsonResponse
    {
        try {
            $userMail = $this->userMail->where('mail', $data->email)->first();

            if (!$userMail) {
                return $this->responseMsg('Email not found', null, 422);
            }

            $user = $this->model->where('user_mail_id', $userMail->id)->first();

            if (!$user) {
                return $this->responseMsg('User not found', null, 422);
            }

            $credentials = [
                'user_mail_id' => $userMail->id,
                'password' => $data->password,
            ];

            if (!$token = JWTAuth::attempt($credentials)) {
                return $this->responseMsg('Invalid credentials', null, 422);
            }

            $user = auth()->user();

            $user->auth_uuid = Str::uuid();
            $user->save();

            $token = JWTAuth::claims([
                'auth_uuid' => $user->auth_uuid
            ])->fromUser($user);

            $user['bearer_token'] = 'Bearer ' . $token;

            // Store device token if provided
            if ($data->device_token) {
                $this->deviceToken->create([
                    'token' => $data->device_token,
                    'device_type' => $data->device_type,
                    'user_id' => $user->id
                ]);
            }

            return $this->responseMsg('Login successful', new ObjResource($user));
        } catch (\Exception $e) {
            \Log::error('Login error: ' . $e->getMessage());
            return $this->responseMsg('Failed to login. Please try again later.', null, 422);
        }
    }

    public function forgetPassword($request): JsonResponse
    {
        try {
            $userMail = $this->userMail->where('mail', $request->email)->first();

            if (!$userMail) {
                return $this->responseMsg('Email not found', null, 422);
            }

            $user = $this->model->where('user_mail_id', $userMail->id)->first();

            if (!$user) {
                return $this->responseMsg('User not found', null, 422);
            }

            if ($userMail->otp_expire_at && Carbon::parse($userMail->otp_expire_at)->isFuture()) {
                $restTime = Carbon::parse($userMail->otp_expire_at)->diffInSeconds(now());
                return $this->responseMsg("Please wait $restTime seconds before requesting a new OTP", null, 422);
            }

            $userMail->otp = $this->generateOtp();
            $userMail->otp_expire_at = now()->addSeconds(180);
            $userMail->save();

            try {
                $response = Mail::to($userMail->mail)->send(new SendOtp($userMail->otp, $userMail->otp_expire_at));
                \Log::info('OTP sent successfully. Please check your email. The code will expire in 60 seconds.');
            } catch (\Exception $e) {
                return $this->responseMsg('Failed to send otp. Please try again later.', null, 500);
            }

            return $this->responseMsg('OTP sent successfully. Please check your email. The code will expire in 60 seconds.', null);
        } catch (\Exception $e) {
            return $this->responseMsg('Failed to send otp. Please try again later.', null, 500);
        }
    }

    public function checkOtp($data)
    {
        try {
            $userMail = $this->userMail->where('mail', $data->email)->first();

            if (!$userMail) {
                return $this->responseMsg('Email not found', null, 422);
            }

            if ($userMail->otp != $data->otp || Carbon::parse($userMail->otp_expire_at) < now()) {
                return $this->responseMsg('Invalid OTP or OTP has expired', null, 422);
            } else {
                if ($data['code']) {
                    $parent = $this->model->where('code', $data['code'])->first();
                    $parent->points = $parent->points + 50;
                    $parent->save();
                }

                $obj = [
                    'name' => $data['name'],
                    'user_mail_id' => $userMail->id,
                    'email' => $userMail->mail,
                    'status' => 1,
                    'password' => Hash::make($data['password']),
                    'code' => $this->generateCode()
                ];

                $user = $this->createData($obj);

                $token = JWTAuth::claims([
                    'user_id' => $user->id,
                    'auth_uuid' => $user->auth_uuid
                ])->fromUser($user);

                $user['bearer_token'] = 'Bearer ' . $token;
                $user['is_register'] = true;

                // store device token
                $deviceToken = [
                    'token' => $data['device_token'],
                    'device_type' => $data['device_type'],
                    'user_id' => $user->id
                ];

                $this->deviceToken->create($deviceToken);

                return $this->responseMsg('user registration successfully', new ObjResource($user));
            }
        } catch (\Exception $e) {
            return $this->responseMsg('Failed to check otp. Please try again later.', null, 500);
        }
    }

    public function resetPassword($request): JsonResponse
    {
        // Check if the user exists
        $userMail = $this->userMail->where('mail', $request->email)->first();
        $user = $this->model->where('user_mail_id', $userMail->id)->first();

        $deviceToken = [
            'token' => $request->device_token,
            'device_type' => $request->device_type,
            'user_id' => $user->id
        ];
        $this->deviceToken->create($deviceToken);

        // Update the user's password
        $user->password = Hash::make($request->password);
        $user->save();
        $token = JWTAuth::claims([
            'user_id' => $user->id,
            'auth_uuid' => $user->auth_uuid
        ])->fromUser($user);

        $user['bearer_token'] = 'Bearer ' . $token . $user->code;
        $userMail->otp = null;
        $userMail->otp_expire_at = null;
        $userMail->save();
        return $this->responseMsg('Password reset successfully', new ObjResource($user));
    }

    // public function sendOtp($phone)
    // {


    //     //check if phone exists
    //     $user = $this->phone->where('phone', $phone)->first();

    //     if (!$user) {
    //         $user = $this->phone->create([
    //             'phone' => $phone,
    //         ]);
    //     }


    //     if ($user->otp_expire_at && $user->otp_expire_at > now()) {
    //         $restTime = Carbon::parse($user->otp_expire_at)->diffInSeconds(now());
    //         return $this->responseMsg("Please wait $restTime seconds before requesting a new OTP", null, 422);
    //     }

    //     $user->otp = $this->generateOtp();
    //     $user->otp_expire_at = now()->addSeconds(180);
    //     $user->save();

    //     $massage = "Your verification code is: " . $user->otp . " thank you for using our travel club";


    //     try {
    //         // $response = Mail::to($user->email)->send(new OtpMail($massage));
    //         $response = Mail::to($user->email)->send(new SendOtp($user->otp, $user->otp_expire_at));
    //         \Log::info('OTP sent successfully. Please check your phone. The code will expire in 60 seconds.' . $response);
    //         return $this->responseMsg('OTP sent successfully. Please check your phone. The code will expire in 60 seconds.', null);
    //     } catch (\Exception $e) {
    //         \Log::info('Failed to send otp. Please try again later.' . $e->getMessage());
    //         return $this->responseMsg('Failed to send otp. Please try again later.', null, 500);
    //     }
    // }

    public function sendOtp($email)
    {
        $user = $this->userMail->where('mail', $email)->first();

        if (!$user) {
            $user = $this->userMail->create([
                'mail' => $email,
                "otp" => $this->generateOtp(),
                "otp_expire_at" => now()->addSeconds(180),
            ]);

            // try {
            $response = Mail::to($user->mail)->send(new SendOtp($user->otp, $user->otp_expire_at));
            \Log::info('OTP sent successfully. Please check your email. The code will expire in 60 seconds.');
            return $this->responseMsg('OTP sent successfully. Please check your email. The code will expire in 60 seconds.', null);
            // } catch (\Exception $e) {
            //     \Log::info('Failed to send otp. Please try again later.' . $e->getMessage());
            //     return $this->responseMsg('Failed to send otp. Please try again later.', null, 500);
            // }
        }

        if ($user->otp_expire_at && $user->otp_expire_at > now()) {
            $restTime = Carbon::parse($user->otp_expire_at)->diffInSeconds(now());
            return $this->responseMsg("Please wait $restTime seconds before requesting a new OTP", null, 422);
        }

        $user->otp = $this->generateOtp();
        $user->otp_expire_at = now()->addSeconds(180);
        $user->save();

        try {
            $response = Mail::to($user->mail)->send(new SendOtp($user->otp, $user->otp_expire_at));
            \Log::info('OTP sent successfully. Please check your email. The code will expire in 60 seconds.');
            return $this->responseMsg('OTP sent successfully. Please check your email. The code will expire in 60 seconds.', null);
        } catch (\Exception $e) {
            \Log::info('Failed to send otp. Please try again later.' . $e->getMessage());
            return $this->responseMsg('Failed to send otp. Please try again later.', null, 500);
        }
    }

    // public function validateOtp($data)
    // {

    //     $phone = $this->phone->where('phone', $data->phone)->first();
    //     $user = $this->model->where('phone_id', $phone->id)->first();

    //     if ($phone->otp != $data->otp || Carbon::parse($phone->otp_expire_at) < now()) {
    //         return $this->responseMsg('Invalid OTP or OTP has expired', null, 422);
    //     } else {
    //         // make the otp null
    //         $phone->otp = null;
    //         $phone->otp_expire_at = null;
    //         $phone->save();
    //         return $this->responseMsg('OTP validated successfully', null);
    //     }
    // }

    public function validateOtp($data)
    {

        $userMail = $this->userMail->where('mail', $data->email)->first();

        if ($userMail->otp != $data->otp || Carbon::parse($userMail->otp_expire_at) < now()) {
            return $this->responseMsg('Invalid OTP or OTP has expired', null, 422);
        } else {
            // make the otp null
            $userMail->otp = null;
            $userMail->otp_expire_at = null;
            $userMail->save();
            return $this->responseMsg('OTP validated successfully', null);
        }
    }

    public function logout($request)
    {
        try {
            $token = JWTAuth::getToken();

            if ($token) {
                JWTAuth::invalidate($token);
                $this->deviceToken->where('token', $request->device_token)->delete();
                return $this->responseMsg('Logout successfully', null);
            } else {
                return $this->responseMsg('Token not provided', null, 400);
            }
        } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
            return $this->responseMsg('Failed to logout', $e->getMessage(), 500);
        }
    }

    public function checkLoyaltyPoints($data)
    {
        try {
            $loyaltyPoints = $this->generalSetting->where('key', 'loyalty_points')->value('value') ?? 5;

            $user = auth('api')->user();
            $parent = $this->model->where('code', $data->code)->first();

            if (!$parent) {
                return $this->responseMsg('Invalid parent code', null, 422);
            }

            $this->updateUserPoints($user, $loyaltyPoints, $data->code);
            $this->updateUserPoints($parent, $loyaltyPoints);

            $this->storePointHistory($user->id, $loyaltyPoints);
            $this->storePointHistory($parent->id, $loyaltyPoints);

            $this->sendLoyaltyNotifications($user, $parent, $loyaltyPoints);

            return $this->responseMsg('Thank you for using our app', null);
        } catch (\Exception $e) {
            return $this->responseMsg('Error', $e->getMessage(), 500);
        }
    }

    private function updateUserPoints($user, $points, $parentCode = null)
    {
        if ($parentCode) {
            $user->parent_code = $parentCode;
        }
        $user->points += $points;
        $user->save();
    }

    private function storePointHistory($userId, $points)
    {
        $this->pointsHistory->create([
            'points' => $points,
            'reference_table' => 'rewards',
            'user_id' => $userId,
        ]);
    }

    private function sendLoyaltyNotifications($user, $parent, $points)
    {
        $this->sendFcm([
            'title' => 'Loyalty Points',
            'body' => "You have received {$points} points.",
            'reference_table' => 'users',
            'reference_id' => $user->id,
            'user_id' => $user->id,
        ], $user->id);

        $this->sendFcm([
            'title' => 'Loyalty Points',
            'body' => "You have received {$points} points.",
            'reference_table' => 'users',
            'reference_id' => $parent->id,
            'user_id' => $parent->id,
        ], $parent->id);
    }


    public function updateProfile($date)
    {
        try {
            $user = auth('api')->user();

            if (isset($date['image']) && $date['image'] instanceof UploadedFile) {
                if (!empty($user->image)) {
                    $this->deleteFile($user->image);
                }

                $imagePath = $this->handleFile($date['image'], 'users');
            } else {
                $imagePath = $user->image;
            }

            $date['image'] = $imagePath;

            $this->updateData($user->id, $date);


            return $this->responseMsg('Profile updated successfully', new ObjResource($user->refresh()));
        } catch (\Exception $e) {
            return $this->responseMsg('Failed to update profile', $e->getMessage(), 500);
        }
    }

    public function updatePassword($data)
    {
        if (!Hash::check(request('current_password'), auth('api')->user()->password)) {
            return $this->responseMsg('Invalid current password', null, 422);
        }


        $user = auth('api')->user();
        $user->password = Hash::make($data['new_password']);
        $user->save();

        return $this->responseMsg('Password updated successfully', new ObjResource($user));
    }

    public function deleteAccount()
    {
        try {
            $user = auth('api')->user();
            $user->delete();
            return $this->responseMsg('Account deleted successfully', null);
        } catch (\Exception $e) {
            return $this->responseMsg('Failed to delete account', $e->getMessage(), 500);
        }
    }
}
