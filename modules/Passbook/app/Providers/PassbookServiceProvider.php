<?php

namespace Passbook\Providers;

use Module\ModulesServiceProvider;

class PassbookServiceProvider extends ModulesServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        parent::register('Passbook');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot('Passbook');
    }
}
