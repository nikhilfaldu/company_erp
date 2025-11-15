<?php

namespace SalaryIncrement\Providers;

use Module\ModulesServiceProvider;

class SalaryIncrementServiceProvider extends ModulesServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        parent::register('SalaryIncrement');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot('SalaryIncrement');
    }
}
