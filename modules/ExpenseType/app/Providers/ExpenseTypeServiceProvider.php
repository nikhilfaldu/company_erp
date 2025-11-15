<?php

namespace ExpenseType\Providers;

use Module\ModulesServiceProvider;

class ExpenseTypeServiceProvider extends ModulesServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        parent::register('ExpenseType');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot('ExpenseType');
    }
}
