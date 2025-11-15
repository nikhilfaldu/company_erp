<?php

namespace ERPSchools\Providers;

use Module\ModulesServiceProvider;

class ERPSchoolsServiceProvider extends ModulesServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        parent::register('ERPSchools');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot('ERPSchools');
    }
}
