<?php

namespace Expense\Providers;

use Module\ModulesServiceProvider;

class ExpenseServiceProvider extends ModulesServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        parent::register('Expense');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot('Expense');
    }
}
