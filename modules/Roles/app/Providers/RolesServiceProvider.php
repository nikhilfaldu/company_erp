<?php

namespace Roles\Providers;

use Module\ModulesServiceProvider;

class RolesServiceProvider extends ModulesServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        parent::register('Roles');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot('Roles');
    }
}
