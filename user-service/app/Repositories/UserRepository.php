<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    public function create(array $data)
    {
        // Logic to create a new user in the database
        return User::create($data);
    }
    public function findByEmail(string $email)
    {
        // Logic to find a user by email
        return User::where('email', $email)->first();
    }
}