<?php

namespace StaffLeaveType\Providers;

use Module\ModulesServiceProvider;

class StaffLeaveTypeServiceProvider extends ModulesServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        parent::register('StaffLeaveType');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot('StaffLeaveType');
    }
}
