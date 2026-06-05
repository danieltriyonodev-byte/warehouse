<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// Tempel ke application/config/hooks.php
// Pastikan di application/config/config.php: $config['enable_hooks'] = TRUE;

$hook['post_controller_constructor'][] = [
    'class'    => 'Warehouse_auth_hook',
    'function' => 'protect',
    'filename' => 'Warehouse_auth_hook.php',
    'filepath' => 'hooks',
];

$hook['post_controller_constructor'][] = [
    'class'    => 'Warehouse_security_headers_hook',
    'function' => 'apply',
    'filename' => 'Warehouse_security_headers_hook.php',
    'filepath' => 'hooks',
];
