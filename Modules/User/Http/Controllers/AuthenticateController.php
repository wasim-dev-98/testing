<?php

namespace Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Modules\User\Services\AuthService;
use Modules\User\Http\Requests\RegisterRequest;
use Illuminate\Support\Facades\Auth;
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
        'login' => 'required',
        'password' => 'required'
    ]);

   $loginInput = trim($request->login);
$phone = preg_replace('/\D/', '', $loginInput);

$user = User::where('email', $loginInput)
    ->orWhere('phone', $loginInput)
    ->orWhereRaw("REPLACE(REPLACE(REPLACE(phone, '+', ''), '-', ''), ' ', '') = ?", [$phone])
    ->first();

    if (!$user) {
        return response()->json(['message' => 'User not found'], 404);
    }

    if (!Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Wrong password'], 401);
    }

    Auth::login($user);

    if ($user->role == 'admin') {
        return response()->json([
            'message' => 'Admin login success',
            'redirect' => '/admin/dashboard'
        ]);
    }

    if (in_array($user->role, ['male_teacher', 'female_teacher'])) {
        return response()->json([
            'message' => 'Teacher login success',
            'redirect' => '/teacher/dashboard'
        ]);
    }

    if ($user->role == 'parent') {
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