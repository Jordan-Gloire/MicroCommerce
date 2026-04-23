<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(private AuthService $service) {}

    public function register(RegisterRequest $request)
    {
        $data = $request->validated();

        $user = $this->service->register($data);

        return response()->json([
            'success' => true,
            'message' => 'Utilisateur enregistré avec succès',
            'data' => $user
        ], 201);
    }

 public function login(Request $request)
{
    $result = $this->service->login(
        $request->only('email', 'password')
    );

    if (!$result) {
        return response()->json([
            'success' => false,
            'message' => 'Email ou mot de passe incorrect',
            'data' => null
        ], 401);
    }

    return response()->json([
        'success' => true,
        'message' => 'Utilisateur connecté avec succès',
        'data' => [
            'user' => new UserResource($result['user']),
            'token' => $result['token']
        ]
    ], 200);
}
    public function logout(Request $request)
    {
        $this->service->logout($request->user());

        return response()->json([
            'success' => true,
            'message' => 'Utilisateur déconnecté avec succès',
            'data' => null
        ], 200);
    }
    public function profile(Request $request)
    {
        $user = $this->service->profile($request->user());

        return response()->json([
            'success' => true,
            'message' => 'Profil utilisateur récupéré avec succès',
            'data' => new UserResource($user)
        ], 200);
    }
}