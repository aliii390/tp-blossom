<?php

namespace App\Providers;

use App\Interfaces\AuthRepoInterface;
use App\Interfaces\MeteoServiceInterface;
use App\Interfaces\PlantesServiceInterface;
use App\Repositories\AuthRepository;
use App\Services\MeteoService;
use App\Services\PlantesService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PlantesServiceInterface::class, PlantesService::class);
        $this->app->bind(MeteoServiceInterface::class, MeteoService::class);
        $this->app->bind(AuthRepoInterface::class, AuthRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
    }
}
