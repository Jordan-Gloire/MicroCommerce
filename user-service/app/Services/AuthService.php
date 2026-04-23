<?php

namespace App\Services;

use App\Http\Resources\UserResource;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(private UserRepository $repo) {}

    public function register(array $data)
    {
        $user = $this->repo->create($data);

        $token = $user->createToken('auth')->plainTextToken;

        return [
            'user' => new UserResource($user),
            'token' => $token
        ];
    }

 public function login(array $credentials)
{
    $user = $this->repo->findByEmail($credentials['email']);

    if (!$user || !Hash::check($credentials['password'], $user->password)) {
        return null;
    }

    $token = $user->createToken('auth')->plainTextToken;

    return [
        'user' => $user,
        'token' => $token
    ];
}
    public function logout($user)
    {
        $user->tokens()->delete();
    }   
    public function profile($user)
    {
        return new UserResource($user);
    }
}