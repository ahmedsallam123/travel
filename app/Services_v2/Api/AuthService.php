<?php

namespace App\Services_v2\Api;

use App\Http\Resources_v2\UserResource as ObjResource;
use App\Mail\OtpMail;
use App\Mail\SendOtp;
use App\Models\DeviceToken;
use App\Models\GeneralSetting;
use App\Models\PointHistory;
use App\Models\User as ObjModel;
use App\Models\UserMail;
use App\Services_v2\BaseService;
use App\Traits\FirebaseNotification;
use App\Traits\WhatsAppOtpSender;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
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
        protected ObjModel $userModel,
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
                'Invalid or expired Google token. Please sign in with Google again.',
                null,
                401
            );
        }
    }


    protected function getGoogleUser($token)
    {
        try {
            return Socialite::driver('google')
                ->stateless()
                ->userFromToken($token);
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $statusCode = $e->getResponse() ? $e->getResponse()->getStatusCode() : 0;
            Log::error('Google userinfo request failed', [
                'status' => $statusCode,
                'body' => $e->getResponse() ? (string) $e->getResponse()->getBody() : null,
                'token' => substr($token, 0, 10) . '...',
            ]);
            throw new \Exception(
                $statusCode === 401
                ? 'The Google token is expired or invalid. Please re-authenticate.'
                : 'Failed to retrieve Google user info (HTTP ' . $statusCode . ').'
            );
        }
    }

    protected function syncUser($googleUser)
    {
        $phone = $googleUser->user['phoneNumber'] ?? null;
        $email = $googleUser->getEmail();
        $name = $googleUser->getName();
        $googleId = $googleUser->getId();
        $avatar = $googleUser->getAvatar();

        $userMail = $this->userMail->updateOrCreate(
            ['mail' => $email],
            ['phone' => $phone]
        );

        // Find existing user by any possible identifier (handles mismatched user_mail_id in DB)
        $existingUser = $this->model
            ->where('google_id', $googleId)
            ->orWhere('email', $email)
            ->orWhere('user_mail_id', $userMail->id)
            ->first();

        $is_register = !$existingUser;

        if ($existingUser) {
            // User found → update in place, never insert
            $existingUser->update([
                'name' => $name,
                'email' => $email,
                'google_id' => $googleId,
                'image' => $avatar,
                'phone' => $phone,
                'user_mail_id' => $userMail->id,
                'status' => 1,
            ]);
            $user = $existingUser->fresh();
        } else {
            // Truly new user → create with a fresh code
            $user = $this->model->create([
                'user_mail_id' => $userMail->id,
                'name' => $name,
                'email' => $email,
                'google_id' => $googleId,
                'image' => $avatar,
                'phone' => $phone,
                'code' => $this->generateCode(),
                'status' => 1,
                'password' => bcrypt(Str::random(24)),
            ]);
        }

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

            // Create phone if provided
            // if (!empty($request['phone'])) {
            //     $phone = $this->phone->firstOrCreate(['phone' => $request['phone']]);
            //     $request['phone'] = $phone->id;
            // }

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
        $user = $this->userModel->where("email", $data['email'])->first();
        if ($user) {
            return $this->responseMsg('User already exists', null, 422);
        }

        $existingPhoneInMail = $this->userMail->where('phone', $data['phone'])->first();
        if ($existingPhoneInMail) {
            $isRelatedToUser = $this->model->where('user_mail_id', $existingPhoneInMail->id)->exists();
            if ($isRelatedToUser) {
                return $this->responseMsg('Phone number is already associated with another account.', null, 422);
            }
        }

        try {
            return $this->sendOtp($data['email'], $data['phone']);
        } catch (\Exception $e) {
            return $this->responseMsg('Failed to register. Please try again later.', $e->getMessage(), 422);
        }
    }

    public function login($data): JsonResponse
    {
        try {
            if (isset($data->email) && $data->email) {
                $userMail = $this->userMail->where('mail', $data->email)->first();
                if (!$userMail) {
                    return $this->responseMsg('Email not found', null, 422);
                }
            } elseif (isset($data->phone) && $data->phone) {
                $userMail = $this->userMail->where('phone', $data->phone)->first();
                if (!$userMail) {
                    return $this->responseMsg('Phone not found', null, 422);
                }
            } else {
                return $this->responseMsg('Email or phone is required', null, 422);
            }

            $user = $this->model->where('user_mail_id', $userMail->id)->first();

            if (!$user) {
                return $this->responseMsg('User account not found.', null, 422);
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
            if (isset($data->device_token) && $data->device_token) {
                $this->deviceToken->create([
                    'token' => $data->device_token,
                    'device_type' => $data->device_type ?? 'unknown',
                    'user_id' => $user->id
                ]);
            }

            return $this->responseMsg('Login successful', new ObjResource($user));
        } catch (\Exception $e) {
            Log::error('Login error: ' . $e->getMessage());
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
            $email = trim((string) $data->email);
            $incomingOtp = trim((string) $data->otp);
            $now = now();

            $user = DB::transaction(function () use ($data, $email, $incomingOtp, $now) {
                $userMail = $this->userMail
                    ->where('mail', $email)
                    ->lockForUpdate()
                    ->first();

                if (!$userMail) {
                    return $this->responseMsg('Email not found', null, 422);
                }

                $storedOtp = trim((string) $userMail->otp);
                $otpExpired = !$userMail->otp_expire_at || Carbon::parse($userMail->otp_expire_at)->lt($now);

                if ($storedOtp === '' || $storedOtp !== $incomingOtp || $otpExpired) {
                    return $this->responseMsg('Invalid OTP or OTP has expired', null, 422);
                }

                if (isset($data['code']) && $data['code']) {
                    $parent = $this->model->where('code', $data['code'])->first();
                    if ($parent) {
                        $parent->points = $parent->points + 50;
                        $parent->save();
                    }
                }

                $user = $this->model->where('user_mail_id', $userMail->id)->first();

                if (!$user) {
                    $user = $this->model->create([
                        'name' => $data['name'] ?? 'User',
                        'user_mail_id' => $userMail->id,
                        'email' => $userMail->mail,
                        'phone' => $userMail->phone,
                        'status' => 1,
                        'email_verify' => true,
                        'password' => Hash::make($data['password']),
                        'code' => $this->generateCode()
                    ]);
                } else {
                    $user->update([
                        'name' => $data['name'] ?? $user->name,
                        'phone' => $userMail->phone,
                        'status' => 1,
                        'email_verify' => true,
                        'password' => Hash::make($data['password']),
                    ]);
                }

                // Consume OTP after successful registration/login.
                $userMail->otp = null;
                $userMail->otp_expire_at = null;
                $userMail->save();

                return $user;
            });

            if ($user instanceof JsonResponse) {
                return $user;
            }

            $token = $this->createAuthToken($user);
            $user['bearer_token'] = 'Bearer ' . $token;
            $user['is_register'] = true;

            // store device token (wrapped separately so a DB warning doesn't kill registration)
            if (isset($data['device_token'])) {
                try {
                    $this->deviceToken->create([
                        'token' => $data['device_token'],
                        'device_type' => $data['device_type'] ?? 'unknown',
                        'user_id' => $user->id
                    ]);
                } catch (\Exception $e) {
                    Log::warning('checkOtp: failed to store device token: ' . $e->getMessage());
                }
            }

            return $this->responseMsg('User registration successfully', new ObjResource($user));
        } catch (\Exception $e) {
            Log::error('checkOtp error: ' . $e->getMessage());
            return $this->responseMsg('Failed to check OTP. Please try again.', null, 500);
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
        $userMail->otp = '000000';
        $userMail->otp_expire_at = now();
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

    public function sendOtp($email, $phone)
    {
        $userMail = $this->userMail->where('mail', $email)->first();

        if (!$userMail) {
            $userMail = $this->userMail->create([
                'mail' => $email,
                "otp" => $this->generateOtp(),
                "otp_expire_at" => now()->addSeconds(180),
                "phone" => $phone,
            ]);

            try {
                $response = Mail::to($userMail->mail)->send(new SendOtp($userMail->otp, $userMail->otp_expire_at));
                \Log::info('OTP sent successfully. Please check your email. The code will expire in 60 seconds.');
                return $this->responseMsg('OTP sent successfully. Please check your email. The code will expire in 60 seconds.', null);
            } catch (\Exception $e) {
                \Log::info('Failed to send otp. Please try again later.' . $e->getMessage());
                return $this->responseMsg('Failed to send otp. Please try again later.', null, 500);
            }
        }

        $existingUser = $this->model->where('user_mail_id', $userMail->id)->exists();

        if ($existingUser) {
            return $this->responseMsg('The user already exists.', null, 422);
        }

        if ($userMail->otp_expire_at && $userMail->otp_expire_at > now()) {
            $restTime = Carbon::parse($userMail->otp_expire_at)->diffInSeconds(now());
            return $this->responseMsg("Please wait $restTime seconds before requesting a new OTP", null, 422);
        }

        $userMail->otp = $this->generateOtp();
        $userMail->otp_expire_at = now()->addSeconds(180);
        $userMail->save();

        try {
            $response = Mail::to($userMail->mail)->send(new SendOtp($userMail->otp, $userMail->otp_expire_at));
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
