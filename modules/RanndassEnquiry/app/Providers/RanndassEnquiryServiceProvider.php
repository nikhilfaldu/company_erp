<?php

namespace RanndassEnquiry\Providers;

use Module\ModulesServiceProvider;

class RanndassEnquiryServiceProvider extends ModulesServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        parent::register('RanndassEnquiry');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot('RanndassEnquiry');
    }
}
