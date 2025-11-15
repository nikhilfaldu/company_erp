<?php

namespace StaffLeaveApply\Providers;

use Module\ModulesServiceProvider;

class StaffLeaveApplyServiceProvider extends ModulesServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        parent::register('StaffLeaveApply');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot('StaffLeaveApply');
    }
}
