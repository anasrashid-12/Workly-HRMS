<?php

namespace App\Actions\Config\Module;

class StoreSiteConfig
{
    public static function handle(): array
    {
        $input = request()->validate([
            'enable_site' => 'boolean',
        ], [], [
            'enable_site' => __('global.enable', ['attribute' => __('site.site')]),
        ]);

        return $input;
    }
}
