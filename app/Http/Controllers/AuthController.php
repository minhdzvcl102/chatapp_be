<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Pest\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $params = $request->post();
        // Kiểm tra đủ field không
        if (empty($params['userName']) || empty($params['password'])) {
            return response()->json([
                'code' => 400,
                'msg'  => 'Missing credentials',
                'data' => null,
            ], 400);
        }

        // Attempt login
        if (!Auth::attempt(['name' => $params['userName'], 'password' => $params['password']])) {
            return response()->json([
                'code' => 401,
                'msg'  => 'Invalid credentials',
                'data' => null,
            ], 401);
        }

        $user = Auth::user();

        $token        = $user->createToken('auth-token')->plainTextToken;
        $refreshToken = Str::random(60);

        return $this->renderSuccess([
            'token'        => $token,
            'user'         => $user,
        ]);
    }

    public function register(Request $request)
    {
        try {
            $request->validate([
                'username' => 'required|min:3|max:20|unique:users,name',
                'email' => 'required|unique:users,email|email',
                'password' => 'required|min:6'
            ]);

            $user = User::create([
                'name' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password)
            ]);

            $token = $user->createToken('auth_token')->plainTextToken;

            return $this->renderSuccess([
                'message' => 'Register success',
                'user' => $user,
                'token' => $token,
            ]);
        } catch (Exception $err) {
            Log::info($err->getMessage());
            return $this->renderError($err->getMessage());
        }
    }
}
