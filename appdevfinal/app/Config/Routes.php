<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Admin');
$routes->setDefaultMethod('login');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

// Route Definitions
$routes->get('/', 'Admin::login'); // Default route
$routes->get('admin/login', 'Admin::login');
$routes->get('admin/register', 'Admin::register');
$routes->post('admin/processLogin', 'Admin::processLogin');
$routes->post('admin/processRegister', 'Admin::processRegister');
$routes->get('admin/logout', 'Admin::logout');
$routes->get('admin/checkSession', 'Admin::checkSession');

$routes->get('chat', 'Chat::index');
$routes->get('chat/load', 'Chat::load');
$routes->get('chat/combined', 'Chat::combined');
$routes->post('chat/send', 'Chat::send');
$routes->post('chat/delete', 'Chat::delete');