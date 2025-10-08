<?php

namespace App\Interfaces;

use App\Models\Plantes;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Symfony\Component\HttpFoundation\Request;

interface PlanteRepoInterface
{

    public function getAllPlante();
    public function  createPlante(array $data): Plantes;
    public function findByPlante(string $name): Collection;
    public function Delete(int $id): Plantes;
  




}