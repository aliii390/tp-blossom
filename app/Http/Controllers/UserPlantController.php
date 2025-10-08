<?php

namespace App\Http\Controllers;

use App\Interfaces\MeteoServiceInterface;
use App\Models\Plantes;
use App\Traits\HttpResponses;
use Illuminate\Http\Request;


class UserPlantController extends Controller
{
    use HttpResponses;
    
    private $meteoService;
    
    public function __construct(MeteoServiceInterface $meteoService)
    {
        $this->meteoService = $meteoService;
    }
    
     /**
     * @OA\GET(
     *     path="/user/plants",
     *     summary="Get a list of plants for the authenticated user",
     *     parameters={},
     *     tags={"User Plants"},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=401, description="Unauthorized")
     * )
     */



  public function index(Request $request)
{
    $user = $request->user();
    // withPivot pour recupe la ville
    $plants = $user->plantes()->withPivot('ville')->get();
    
    foreach($plants as $plant) {
        if($plant->pivot->ville) {
            $meteo = $this->meteoService->getMeteo($plant->pivot->ville, 1);
            $plant->current_humidity = $meteo[0]['avghumidity'] ?? null;
            
            $benchmarks = json_decode($plant->watering_general_benchmark, true);
            $plant->needs_water = $this->besoinDeau($plant->current_humidity, $benchmarks);
        }
    }

    return $this->success($plants);
}


      /**
     * @OA\POST(
     *     path="/user/plant",
     *     summary="Create a new plant for the authenticated user",
     *    parameters={
     *         @OA\Parameter(name="common_name", in="query", required=true, @OA\Schema(type="string")),
     *         @OA\Parameter(name="watering_general_benchmark", in="query", required=true, @OA\Schema(type="array", @OA\Items(type="string"))),
     *     },
     *     tags={"User Plants"},
     *     @OA\Response(response=201, description="Plant created successfully"),
     *     @OA\Response(response=401, description="Unauthorized")
     * )
     */

public function store(Request $request)
{
    $validated = $request->validate([
        'common_name' => 'required|string|max:255',
        'watering_general_benchmark' => 'required|array',
        'ville' => 'required|string|max:255'
    ]);

    $user = $request->user();

    $plant = Plantes::create([
        'common_name' => $request->common_name,
        'watering_general_benchmark' => json_encode($request->watering_general_benchmark),
    ]);

    // je recup la ville de l'user
    $user->plantes()->attach($plant->id, ['ville' => $request->ville]);

    // Récupérer la plante avec les données de la relation
    $plant = $user->plantes()->withPivot('ville')->find($plant->id);
    
    // ajoute la meteo pour une nouvelle plante
    if($plant->pivot->ville) {
        $meteo = $this->meteoService->getMeteo($plant->pivot->ville, 1);
        $plant->current_humidity = $meteo[0]['avghumidity'] ?? null;
        $plant->needs_water = $this->besoinDeau($plant->current_humidity, json_decode($plant->watering_general_benchmark, true));
    }
    
    return $this->success($plant, "plante créer par " . $user->name, 201);
}


    /**
     * @OA\DELETE(
     *     path="/user/plant/{id}",
     *     summary="Delete a plant for the authenticated user",
     *    parameters={
     *         @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     },
     *     tags={"User Plants"},
     *     @OA\Response(response=200, description="Plant deleted successfully"),
     *     @OA\Response(response=401, description="Unauthorized")
     * )
     */

    public function destroy($id, Request $request){

        $user = $request->user();
        $plant = $user->plantes()->find($id);
        if (!$plant) {
            return $this->error(null, 'plante non trouver', 404);
        }
       
        $user->plantes()->detach($plant->id);
        $plant->delete();
        return $this->success(null, 'plante supprimer', 201);
    }

    private function besoinDeau($humiditeActuelle, $benchmarks)
    {
    // si l humidite est bas la plante a besoin d'eau
    if ($humiditeActuelle < 40) {
        return true;
    }
    
    // si l humidite est haut la plante a pas besoin d'eau
    if ($humiditeActuelle > 80) {
        return false;
    }
        $minHumidity = min($benchmarks);
        return $humiditeActuelle < $minHumidity;
    }
}