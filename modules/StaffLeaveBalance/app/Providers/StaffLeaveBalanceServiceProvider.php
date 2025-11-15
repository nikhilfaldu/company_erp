<?php

namespace StaffLeaveBalance\Providers;

use Module\ModulesServiceProvider;

class StaffLeaveBalanceServiceProvider extends ModulesServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        parent::register('StaffLeaveBalance');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot('StaffLeaveBalance');
    }
}
