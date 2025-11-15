<?php

namespace StaffLeaveApproval\Providers;

use Module\ModulesServiceProvider;

class StaffLeaveApprovalServiceProvider extends ModulesServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        parent::register('StaffLeaveApproval');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot('StaffLeaveApproval');
    }
}
