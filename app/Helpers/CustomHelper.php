<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Artisan;

if (! function_exists('facebook_time_ago')) {
    function facebook_time_ago($datetime)
    {
        // Ensure we have a Carbon instance with the app timezone
        if ($datetime instanceof Carbon) {
            $carbon = $datetime->copy();
        } else {
            $carbon = Carbon::parse($datetime);
        }

        // Get current time
        $now = Carbon::now();

        // Calculate the difference in seconds (absolute value)
        $diff = abs($now->diffInSeconds($carbon));

        if ($diff < 60) {
            return 'Just now';
        } elseif ($diff < 3600) {
            return floor($diff / 60) . 'm';
        } elseif ($diff < 86400) {
            return floor($diff / 3600) . 'h';
        } elseif ($diff < 604800) { // 7 days
            return floor($diff / 86400) . 'd';
        } elseif ($diff < 2419200) { // 4 weeks
            return floor($diff / 604800) . 'w';
        } elseif ($diff < 29030400) { // 12 months
            return floor($diff / 2419200) . 'mo';
        } else {
            return floor($diff / 29030400) . 'y';
        }
    }
}


if (!function_exists('without_cache')) {
    function without_cache($path): string
    {
        return asset($path) . cache_busting($path);
    }
}

if (!function_exists('cache_busting')) {
    function cache_busting($path): string
    {
        if (file_exists(public_path($path))) {
            $timestamp = filemtime(public_path($path));
            return '?id=' . md5($timestamp);
        }
        return '?id=' . md5(time());
    }
}

if (!function_exists('optimize')) {
    function optimize(): true
    {
        Artisan::call('optimize:clear');
        return true;
    }
}
