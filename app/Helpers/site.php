<?php

use Illuminate\Support\Facades\DB;

if (!function_exists('site_setting')) {
    function site_setting($key, $default = null) {
        $setting = DB::table('site_settings')->where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }
}