<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'Auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['login']  = 'Auth/login';
$route['logout'] = 'Auth/logout';

$route['dashboard']          = 'Dashboard/index';
$route['analytics']          = 'Analytics/index';

$route['tickets']            = 'Tickets/index';
$route['tickets/create']     = 'Tickets/create';
$route['tickets/store']      = 'Tickets/store';
$route['tickets/view/(:num)']= 'Tickets/view/$1';
$route['tickets/level2/(:num)'] = 'Tickets/level2/$1';
$route['tickets/level2_store/(:num)'] = 'Tickets/level2_store/$1';
$route['tickets/level3/(:num)'] = 'Tickets/level3/$1';
$route['tickets/level3_store/(:num)'] = 'Tickets/level3_store/$1';
$route['tickets/level4/(:num)'] = 'Tickets/level4/$1';
$route['tickets/level4_store/(:num)'] = 'Tickets/level4_store/$1';
