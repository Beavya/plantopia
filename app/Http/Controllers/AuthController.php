<?php

namespace App\Http\Controllers;

use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $this->authService->register($request->validated());

        if ($request->ajax()) {
            return response()->json([
                'redirect' => route('login'),
            ]);
        }

        return redirect()->route('login');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        try {
            $this->authService->login(
                $request->only('email', 'password')
            );
        } catch (ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'errors' => $e->errors(),
                ], 422);
            }

            throw $e;
        }

        $request->session()->regenerate();

        if ($request->ajax()) {
            return response()->json([
                'redirect' => route('home'),
            ]);
        }

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        $this->authService->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendNewPassword(ForgotPasswordRequest $request)
    {
        $this->authService->sendNewPassword($request->email);

        if ($request->ajax()) {
            return response()->json([
                'redirect' => route('login'),
            ]);
        }

        return redirect()->route('login');
    }
}
