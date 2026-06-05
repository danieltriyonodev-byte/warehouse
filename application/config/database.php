<?php
defined('BASEPATH') OR exit('No direct script access allowed');


$active_group = 'default';
$query_builder = TRUE;

$db['default'] = array(
	'dsn'	=> '',
	'hostname' => getenv('WAREHOUSE_DB_HOST') ?: 'localhost',
	'username' => getenv('WAREHOUSE_DB_USER') ?: 'root',
	'password' => getenv('WAREHOUSE_DB_PASS') !== false ? getenv('WAREHOUSE_DB_PASS') : '',
	'database' => getenv('WAREHOUSE_DB_NAME') ?: 'warehouse',
	'dbdriver' => 'mysqli',
	'dbprefix' => '',
	'pconnect' => FALSE,
	'db_debug' => (ENVIRONMENT !== 'production'),
	'cache_on' => FALSE,
	'cachedir' => '',
	'char_set' => 'utf8',
	'dbcollat' => 'utf8_general_ci',
	'swap_pre' => '',
	'encrypt' => FALSE,
	'compress' => FALSE,
	'stricton' => FALSE,
	'failover' => array(),
	'save_queries' => TRUE
);
