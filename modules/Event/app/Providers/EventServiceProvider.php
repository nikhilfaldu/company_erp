<?php

namespace Event\Providers;

use Module\ModulesServiceProvider;

class EventServiceProvider extends ModulesServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        parent::register('Event');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot('Event');
    }
}
