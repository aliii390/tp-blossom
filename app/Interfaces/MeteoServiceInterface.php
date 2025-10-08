<?php

namespace App\Interfaces;

interface MeteoServiceInterface
{

    public function getMeteo(string $ville, int $jourPourServiceMeteo):array;
}