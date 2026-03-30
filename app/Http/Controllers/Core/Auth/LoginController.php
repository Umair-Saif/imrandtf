<?php

namespace App\Http\Controllers\Core\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Repositories\Core\StatusRepository;
use App\Repositories\Core\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['login']]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:100',
            'password' => 'required|string|max:50',
        ]);

        // FIX 1: Get email as string
        $email = $request->input('email');
        
        $user = User::query()
            ->where('status_id', resolve(StatusRepository::class)->userActive())
            ->where('email', $email) // Use string value
            ->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => __('default.user_not_found'),
            ], 404);
        }
        
        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => __('default.incorrect_email_or_password'),
            ], 401); // Use 401 for unauthorized
        }

        // FIX 2: Use credentials directly
        $credentials = $request->only('email', 'password');
        
        if ($token = $this->guard()->attempt($credentials)) {
            return $this->respondWithToken($token);
        }

        // Fallback error
        return response()->json([
            'status' => false,
            'message' => __('default.authentication_failed')
        ], 401);
    }

    private function respondWithToken($token): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Carbon::now()->addYears()->timestamp,
            'user' => auth()->user(),
            'permissions' => array_merge(
                resolve(UserRepository::class)->getPermissionsForFrontEnd(),
                [
                    'is_app_admin' => auth()->user()->isAppAdmin(),
                ]
            ),
        ]);
    }


    private function guard(): \Illuminate\Contracts\Auth\Guard|\Illuminate\Contracts\Auth\StatefulGuard
    {
        return Auth::guard();
    }
}
