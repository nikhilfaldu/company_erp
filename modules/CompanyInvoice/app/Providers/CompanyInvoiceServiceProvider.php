<?php

namespace CompanyInvoice\Providers;

use Module\ModulesServiceProvider;

class CompanyInvoiceServiceProvider extends ModulesServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        parent::register('CompanyInvoice');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot('CompanyInvoice');
    }
}
