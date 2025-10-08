<?php

namespace App\Console\Commands;

use App\Interfaces\MeteoServiceInterface;
use Illuminate\Console\Command;

class MeteoApi extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:meteo-api';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    protected MeteoServiceInterface $meteoService;
  

    public function __construct(MeteoServiceInterface $meteoService)
    {
        parent::__construct();

        $this->meteoService = $meteoService;
      
    }

    /**
     * Execute the console command.
     */
   public function handle()
{
    $this->info('recup la méteo');
    $meteoData = $this->meteoService->getMeteo('lyon', 1);
    $this->info('recup avec succès le GOAT');
    
    // Afficher les données
    foreach ($meteoData as $dayData) {
        $this->info("Humidité moyenne : {$dayData['avghumidity']}%");
    }
}
}
