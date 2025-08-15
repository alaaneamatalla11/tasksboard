<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use App\Traits\ApiResponse;
use Tymon\JWTAuth\Facades\JWTAuth;


class AuthController extends Controller
{
    use ApiResponse;

    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = auth('api')->login($user);

        return $this->successResponse([
            'user'       => $user,
            'token'      => $token,
            'expires_in' => auth('api')->factory()->getTTL() * 60,
        ], 'User created successfully');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (! $token = auth('api')->attempt($credentials)) {
            return $this->errorResponse(null, 'Invalid credentials', 401);
        }

        return $this->successResponse([
            'user'       => auth('api')->user(),
            'token'      => $token,
            'expires_in' => auth('api')->factory()->getTTL() * 60,
        ], 'Login successful');
    }

    public function logout()
    {
        auth('api')->logout();

        return $this->successResponse(null, 'Successfully logged out');
    }

    public function updateUser(Request $request)
    {
        $user = auth('api')->user();

        $user->update($request->only(['name', 'email']));

        return $this->successResponse($user, 'User updated successfully');
    }
    public function getUser(Request $request)
    {
        $user = auth('api')->user();

        // $user->update($request->only(['name', 'email']));

        return $this->successResponse($user, 'User fetched successfully');
    }
    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return $this->successResponse(null, 'Rest link sent successfully');
        } else {
            return $this->errorResponse(null, 'Faild to send rest link');
        }
    }
  
    public function resetPassword(Request $request)
{
    $request->validate([
        'token' => 'required|string',
        'email' => 'required|email',
        'password' => 'required|string|min:6|confirmed'
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->password = Hash::make($password);
            $user->save();
        }
    );

    if ($status === Password::PASSWORD_RESET) {
        return $this->successResponse(null, 'Password reset successfully');
    }

    return $this->errorResponse(null, __($status), 400);
}

public function refresh()
{
    try {
        $newToken = auth('api')->refresh();

        return $this->successResponse([
            'user'       => auth('api')->user(),
            'token'      => $newToken,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
        ], 'Token refreshed successfully');

    } catch (\Exception $e) {
        return $this->errorResponse(null, 'Token is invalid or expired', 401);
    }
}
}



