<?php

namespace Module;

use Illuminate\Support\ServiceProvider;

class ModulesServiceProvider extends ServiceProvider
{
    /**
     * Will make sure that the required modules have been fully loaded
     * @return void
     */

    public function boot()
    {
        if ($module = $this->getModule(func_get_args())) {
            $this->loadRoutesFrom(__DIR__ . '/' . $module . '/routes/web/web.php');
            // $this->loadRoutesFrom(__DIR__ . '/' . $module . '/routes/api/api.php');
            $this->loadMigrationsFrom(__DIR__ . '/' . $module . '/database/migrations');
            $this->loadViewsFrom(__DIR__ . '/' . $module . '/resources/views', $module);
        }
    }

    public function getModule($args)
    {
        return (isset($args[0]) && is_string($args[0])) ? $args[0] : null;
    }
}
