<?php

namespace App\Repositories;

use App\Interfaces\AuthRepoInterface;
use App\Models\User;

class AuthRepository implements AuthRepoInterface
{
  

    public function createUser(array $data): User
    {
        return User::create($data);
    }

    public function findByEmail(string $email): User
    {
        return User::where('email', $email)->first();
    }
    
    // public function getUser(int $id): ?User
    // {
    //     return User::find($id);
    // }
}
