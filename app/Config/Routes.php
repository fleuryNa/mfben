<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', '\App\Modules\Site\Controllers\Portal::index');
$routes->get('index.html', '\App\Modules\Site\Controllers\Portal::index');
$routes->get('pages/actualite-detail.html', '\App\Modules\Site\Controllers\Portal::page/actualite-detail');
$routes->get('pages/actualites.html', '\App\Modules\Site\Controllers\Portal::page/actualites');
$routes->get('pages/budget.html', '\App\Modules\Site\Controllers\Portal::page/budget');
$routes->get('pages/cloture-budgetaire.html', '\App\Modules\Site\Controllers\Portal::page/cloture-budgetaire');
$routes->get('pages/contact.html', '\App\Modules\Site\Controllers\Portal::page/contact');
$routes->get('pages/marche-numerique.html', '\App\Modules\Site\Controllers\Portal::page/marche-numerique');
$routes->get('pages/ministere.html', '\App\Modules\Site\Controllers\Portal::page/ministere');
$routes->get('pages/publications.html', '\App\Modules\Site\Controllers\Portal::page/publications');
$routes->get('pages/recherche.html', '\App\Modules\Site\Controllers\Portal::page/recherche');
$routes->get('pages/reglementation.html', '\App\Modules\Site\Controllers\Portal::page/reglementation');
$routes->get('pages/services.html', '\App\Modules\Site\Controllers\Portal::page/services');
$routes->get('contenus/(:num)', '\App\Modules\Site\Controllers\Portal::detail/$1');
$routes->get('recherche/contenus', '\App\Modules\Site\Controllers\Portal::searchIndex');

$routes->get('login', '\App\Controllers\Login::index');
$routes->post('login', '\App\Controllers\Login::authenticate', ['filter' => 'csrf']);
$routes->post('logout', '\App\Controllers\Login::logout', ['filter' => ['backoffice', 'csrf']]);

require APPPATH . 'Modules/Site/Config/Routes.php';

$routes->get('([0-9]{4})/([0-9]{2})/([0-9]{2})/(:segment)', '\App\Modules\Site\Controllers\Portal::ancienneAdresse/$1/$2/$3/$4');
