<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;

class AuthController extends Controller
{
    protected $service;

    public function __construct(AuthService $service)
    {
        $this->service = $service;
    }

    /**
     * POST /auth/register
     */
    public function register(RegisterRequest $request)
    {
        $result = $this->service->register($request->validated());

        return response()->json([
            'message' => 'Usuario registrado correctamente',
            'user'    => $result['user'],
            'token'   => $result['token'],
        ]);
    }

    /**
     * POST /auth/login
     */
    public function login(LoginRequest $request)
    {
        $result = $this->service->login($request->validated());

        return response()->json([
            'message' => 'Login correcto',
            'user'    => $result['user'],
            'token'   => $result['token'],
        ]);
    }

    /**
     * POST /auth/logout
     */
    public function logout()
    {
        $this->service->logout();

        return response()->json([
            'message' => 'Logout correcto'
        ]);
    }

    /**
     * GET /auth/me
     */
    public function me()
    {
        return response()->json([
            'user' => $this->service->me()
        ]);
    }
}
