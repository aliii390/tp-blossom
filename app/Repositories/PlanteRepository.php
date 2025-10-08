<?php

namespace App\Repositories;


use App\Interfaces\PlanteRepoInterface;
use App\Models\Plantes;
use Illuminate\Database\Eloquent\Collection;

class PlanteRepository implements PlanteRepoInterface
{
  

    public function getAllPlante(): Collection
    {
        return Plantes::all();
    }

    public function createPlante(array $data): Plantes
    {
        return Plantes::create($data);
    }

  

public function findByPlante(string $name): Collection
{
    return Plantes::where('common_name', 'LIKE', '%' . $name . '%')->get();
}


    public function delete(int $id): Plantes
    {
        return Plantes::findOrFail($id);
    }

}
