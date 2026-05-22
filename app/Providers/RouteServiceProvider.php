<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Define the "api" routes for the application.
     */
    public function boot(): void
    {
        parent::boot();

        $this->mapApiRoutes(); // Llama al método para registrar las rutas API
    }

    /**
     * Map the API routes for the application.
     */
    protected function mapApiRoutes(): void
    {
        Route::prefix('api') // Aplica el prefijo /api
            ->middleware('api') // Aplica el middleware API
            ->group(base_path('routes/api.php')); // Carga las rutas desde routes/api.php
    }
}