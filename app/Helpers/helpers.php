<?php

if (!function_exists('getCountryFlag')) {
    function getCountryFlag($country) {
        $flags = [
            'US' => '🇺🇸',
            'GB' => '🇬🇧',
            'CA' => '🇨🇦',
            'MX' => 'mx',
        ];

        return $flags[$country] ?? '🏳️';
    }
}
