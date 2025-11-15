<?php

namespace ExpenseSupplier\Providers;

use Module\ModulesServiceProvider;

class ExpenseSupplierServiceProvider extends ModulesServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        parent::register('ExpenseSupplier');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot('ExpenseSupplier');
    }
}
