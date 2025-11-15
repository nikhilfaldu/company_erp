<?php

namespace Enquiry\Providers;

use Module\ModulesServiceProvider;

class EnquiryServiceProvider extends ModulesServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        parent::register('Enquiry');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot('Enquiry');
    }
}
