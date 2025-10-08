<?php

namespace App\Interfaces;

use App\Models\User;
use Symfony\Component\HttpFoundation\Request;

interface AuthRepoInterface
{

    public function createUser(array $data ): User;
    public function findByEmail(string $email ): User;
    // public function getUser(int $id): ?User;
  




}