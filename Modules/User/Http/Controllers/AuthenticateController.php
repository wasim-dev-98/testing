<?php

namespace Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Modules\User\Services\AuthService;
use Modules\User\Http\Requests\RegisterRequest;

class AuthenticateController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    // REGISTER
    public function register(RegisterRequest $request)
    {
        $user = $this->authService->register($request->validated());

        return redirect()->route('user.login');
    }

  
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required', // email or phone
            'password' => 'required',
            'otp' => 'nullable'
        ]);

        // 1. FIND USER (email OR phone)
        $user = User::where('email', $request->login)
                    ->orWhere('phone', $request->login)
                    ->first();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        // 2. CHECK PASSWORD
        if (!Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Wrong password'], 401);
        }

        // =================================================
        // 🟢 ADMIN LOGIN (email + password)
        // =================================================
        if ($user->role == 'admin') {

            Auth::login($user);

            return response()->json([
                'message' => 'Admin login success',
                'redirect' => '/admin/dashboard'
            ]);
        }

        // =================================================
        // 🟡 TEACHER LOGIN (phone + password)
        // male_teacher / female_teacher
        // =================================================
        if ($user->role == 'male_teacher' || $user->role == 'female_teacher') {

            Auth::login($user);

            return response()->json([
                'message' => 'Teacher login success',
                'redirect' => '/teacher/dashboard'
            ]);
        }

        // =================================================
        // 🔵 PARENT LOGIN (phone + password + OTP first time)
        // =================================================
        if ($user->role == 'parent') {

            // FIRST LOGIN → SEND OTP
            if ($user->is_first_login) {

                $otp = rand(100000, 999999);

                $user->otp_code = $otp;
                $user->otp_expires_at = now()->addMinutes(5);
                $user->save();

                // send WhatsApp OTP (API)
                // sendWhatsApp($user->phone, $otp);

                return response()->json([
                    'message' => 'OTP sent to WhatsApp',
                    'require_otp' => true
                ]);
            }

            // OTP REQUIRED
            if (!$request->otp) {
                return response()->json([
                    'message' => 'OTP required'
                ], 422);
            }

            // CHECK OTP
            if ($request->otp != $user->otp_code) {
                return response()->json([
                    'message' => 'Invalid OTP'
                ], 401);
            }

            if (now()->greaterThan($user->otp_expires_at)) {
                return response()->json([
                    'message' => 'OTP expired'
                ], 401);
            }

            // SUCCESS LOGIN
            $user->is_first_login = false;
            $user->otp_code = null;
            $user->otp_expires_at = null;
            $user->save();

            Auth::login($user);

            return response()->json([
                'message' => 'Parent login success',
                'redirect' => '/parent/dashboard'
            ]);
        }

        return response()->json(['message' => 'Invalid role'], 403);
    }
    // LOGOUT
    public function logout()
    {
        auth()->logout();

        return redirect()->route('user.login');
    }
}