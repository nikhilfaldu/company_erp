<?php

namespace AnnualCalendar\Providers;

use Module\ModulesServiceProvider;

class AnnualCalendarServiceProvider extends ModulesServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        parent::register('AnnualCalendar');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot('AnnualCalendar');
    }
}
