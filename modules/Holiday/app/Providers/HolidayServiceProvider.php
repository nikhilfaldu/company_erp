<?php

namespace Holiday\Providers;

use Module\ModulesServiceProvider;

class HolidayServiceProvider extends ModulesServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        parent::register('Holiday');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot('Holiday');
    }
}
