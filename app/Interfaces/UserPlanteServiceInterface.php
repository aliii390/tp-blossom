<?php

namespace App\Interfaces;


use App\Models\Plantes;
use App\Models\User;
use App\Services\MeteoService;

interface UserPlanteServiceInterface
{
    public function ajoutPlanteUser(User $user, string $ville, Plantes $plantes, MeteoServiceInterface $meteoService): array;   
}