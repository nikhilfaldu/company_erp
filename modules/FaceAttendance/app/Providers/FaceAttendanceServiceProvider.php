<?php

namespace FaceAttendance\Providers;

use Module\ModulesServiceProvider;

class FaceAttendanceServiceProvider extends ModulesServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        parent::register('FaceAttendance');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot('FaceAttendance');
    }
}
