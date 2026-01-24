<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    // Web Login (for Blade UI)
    public function loginWeb(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $credentials = $request->only('email', 'password');

        if (!$token = auth()->attempt($credentials)) {
            return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
        }

        $user = auth()->user();
        $redirectUrl = $user->getRedirectUrl();

        // Set JWT token as httpOnly cookie and redirect to Next.js
        return redirect()->away($redirectUrl)->cookie(
            'auth_token',
            $token,
            config('jwt.ttl'),
            '/',
            null,
            false,
            true, // HttpOnly
            false,
            'lax'
        );
    }

    // Web Logout
    public function logoutWeb()
    {
        auth()->logout();

        return redirect()->route('login')->cookie(
            'auth_token',
            '',
            -1,
            '/',
            null,
            false,
            true,
            false,
            'lax'
        );
    }

    // API Methods
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'department' => 'required|in:pgo,ppdo',
            'role' => 'nullable|in:super_admin,admin,user',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'employee_id' => 'required|string|unique:users',
            'position' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'firstname' => $request->firstname,
            'lastname' => $request->lastname,
            'department' => $request->department,
            'role' => $request->role ?? 'user',
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'employee_id' => $request->employee_id,
            'position' => $request->position,
        ]);

        $token = JWTAuth::fromUser($user);

        return response()->json([
            'message' => 'User registered successfully',
            'user' => $user,
            'token' => $token,
            'redirect_url' => $user->getRedirectUrl(),
        ], 201)->cookie(
            'auth_token',
            $token,
            config('jwt.ttl'),
            '/',
            null,
            false,
            true, // HttpOnly
            false,
            'lax'
        );
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $credentials = $request->only('email', 'password');

        if (!$token = auth()->attempt($credentials)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        $user = auth()->user();

        return response()->json([
            'message' => 'Login successful',
            'user' => $user,
            'token' => $token,
            'redirect_url' => $user->getRedirectUrl(),
        ])->cookie(
            'auth_token',
            $token,
            config('jwt.ttl'),
            '/',
            null,
            false,
            true, // HttpOnly
            false,
            'lax'
        );
    }

    public function me(Request $request)
    {
        $user = auth()->user();

        return response()->json([
            'user' => $user,
            'redirect_url' => $user->getRedirectUrl(),
        ]);
    }

    public function logout()
    {
        auth()->logout();

        return response()->json([
            'message' => 'Successfully logged out'
        ])->cookie(
            'auth_token',
            '',
            -1,
            '/',
            null,
            false,
            true,
            false,
            'lax'
        );
    }

    public function refresh()
    {
        $token = auth()->refresh();
        $user = auth()->user();

        return response()->json([
            'token' => $token,
            'user' => $user,
        ])->cookie(
            'auth_token',
            $token,
            config('jwt.ttl'),
            '/',
            null,
            false,
            true,
            false,
            'lax'
        );
    }
}
