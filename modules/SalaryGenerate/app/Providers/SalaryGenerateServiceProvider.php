<?php

namespace SalaryGenerate\Providers;

use Module\ModulesServiceProvider;

class SalaryGenerateServiceProvider extends ModulesServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        parent::register('SalaryGenerate');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot('SalaryGenerate');
    }
}
