<?php

use App\Models\SettingModel;

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        static $cache = [];
        if (array_key_exists($key, $cache)) {
            return $cache[$key];
        }

        try {
            $cache[$key] = (new SettingModel())->getValue($key, $default);
        } catch (\Throwable $e) {
            $cache[$key] = $default;
        }

        return $cache[$key];
    }
}

if (! function_exists('store_name')) {
    function store_name(): string
    {
        return (string) setting('store_name', 'Bulacania Carinderia');
    }
}

if (! function_exists('peso')) {
    function peso(float|int|string $amount): string
    {
        return '₱' . number_format((float) $amount, 2);
    }
}

if (! function_exists('brand_logo_url')) {
    function brand_logo_url(): string
    {
        // Transparent mark logo for blend-in effect on login page burgundy background
        return base_url('assets/brand/Bulacania Carinderia Logo.png?v=2');
    }
}

if (! function_exists('brand_mark_url')) {
    function brand_mark_url(): string
    {
        // Compact brand mark
        return base_url('assets/brand/Bulacania Carinderia Logo.png?v=2');
    }
}

if (! function_exists('user_can')) {
    function user_can(string ...$roles): bool
    {
        $role = (string) session('role_slug');
        return $role !== '' && in_array($role, $roles, true);
    }
}
