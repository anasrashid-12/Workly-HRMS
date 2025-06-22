<?php

namespace App\Concerns;

use App\Models\Config\Config;
use App\Support\SetConfig;

trait SetConfigForJob
{
    public function setConfig(array $modules = ['general', 'system'])
    {
        $config = Config::query()
            ->whereIn('name', $modules)
            ->pluck('value', 'name')->all();

        (new SetConfig)->set($config);
    }
}
