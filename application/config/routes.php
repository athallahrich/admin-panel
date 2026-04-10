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

// Auto-generated API routes (by org_id)
$route['api/org/(:num)/dashboard']          = 'api/dashboard/$1';
$route['api/org/(:num)/products']           = 'api/products/$1';
$route['api/org/(:num)/products/(:num)']    = 'api/products/$1/$2';
$route['api/org/(:num)/categories']         = 'api/categories/$1';
$route['api/org/(:num)/categories/(:num)']  = 'api/categories/$1/$2';
$route['api/org/(:num)/config']             = 'api/config/$1';

// Slug-based API routes (custom base URL)
$route['api/(:any)/(:any)/(:num)'] = 'api/resolve/$1/$2/$3';
$route['api/(:any)/(:any)']        = 'api/resolve/$1/$2';
