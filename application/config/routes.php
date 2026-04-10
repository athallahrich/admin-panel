<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'dashboard';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['dashboard'] = 'dashboard/index';
$route['content/settings'] = 'content/settings';
$route['subscriptions'] = 'subscriptions/index';
$route['products/grid'] = 'products/grid';
$route['products/edit/(:num)'] = 'products/edit/$1';
$route['products/edit'] = 'products/edit';
