<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * La ruta a la que se redirige tras el login.
     */
    public const HOME = '/dashboard';

    public function boot(): void
    {
        parent::boot();
    }
}