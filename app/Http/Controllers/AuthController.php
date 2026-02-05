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
        
        // Dynamic redirect support
        $redirectUrl = $request->get('redirect_uri', $user->getRedirectUrl());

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
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'extension' => 'nullable|string|max:255',
            'office' => 'required|in:pgo,ppdo,psoc',
            'role' => 'nullable|in:super admin,admin,user',
            'department' => 'nullable|in:' . implode(',', \App\Enums\Department::values()),
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'employee_id' => 'required|string|unique:users',
            'position' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'extension' => $request->extension,
            'office' => $request->office,
            'role' => $request->role ?? 'user',
            'department' => $request->department,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'employee_id' => $request->employee_id,
            'position' => $request->position,
            'status' => 'active', // Default to active for new registrations
        ]);

        $token = JWTAuth::fromUser($user);
        
        $redirectUrl = $request->get('redirect_uri', $user->getRedirectUrl());

        return response()->json([
            'message' => 'User registered successfully',
            'user' => $user,
            'token' => $token,
            'redirect_url' => $redirectUrl,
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
        
        $redirectUrl = $request->get('redirect_uri', $user->getRedirectUrl());

        return response()->json([
            'message' => 'Login successful',
            'user' => $user,
            'token' => $token,
            'redirect_url' => $redirectUrl,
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
