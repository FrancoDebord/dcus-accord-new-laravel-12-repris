<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

/**
 * Le routage est désormais défini dans bootstrap/app.php (Laravel 11+).
 * Cette classe ne sert plus qu'à porter la constante HOME, référencée par
 * plusieurs contrôleurs d'authentification et par RedirectIfAuthenticated.
 */
class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * @var string
     */
    public const HOME = '/admin/dashboard';
}
