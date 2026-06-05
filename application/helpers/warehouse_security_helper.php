<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('warehouse_generate_random_key')) {
    function warehouse_generate_random_key($length = 32)
    {
        return bin2hex(random_bytes($length));
    }
}

if (!function_exists('warehouse_is_https')) {
    function warehouse_is_https()
    {
        return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
    }
}
