<?php

$routes->group('admin', ['namespace' => '\App\Modules\Site\Controllers'], static function ($routes) {
    $routes->get('login', '\App\Controllers\Login::index');
    $routes->post('login', '\App\Controllers\Login::authenticate', ['filter' => 'csrf']);
    $routes->get('mot-de-passe-oublie', '\App\Controllers\PasswordReset::requestForm');
    $routes->post('mot-de-passe-oublie', '\App\Controllers\PasswordReset::sendLink', ['filter' => 'csrf']);
    $routes->get('reinitialiser/(:segment)', '\App\Controllers\PasswordReset::resetForm/$1');
    $routes->post('reinitialiser/(:segment)', '\App\Controllers\PasswordReset::reset/$1', ['filter' => 'csrf']);
    $routes->post('logout', '\App\Controllers\Login::logout', ['filter' => ['backoffice', 'csrf']]);
    $routes->get('/', '\App\Modules\Dashboard\Controllers\Dashboard::index', ['filter' => 'backoffice']);

    $routes->get('acces/journal', 'Accounts::journal', ['filter' => 'backoffice:audit.read']);
    $routes->group('utilisateurs', ['filter' => 'backoffice:accounts.manage'], static function ($routes) {
        $routes->get('/', 'Accounts::index');
        $routes->get('nouveau', 'Accounts::create');
        $routes->get('modifier/(:num)', 'Accounts::edit/$1');
        $routes->post('enregistrer', 'Accounts::save', ['filter' => 'csrf']);
        $routes->post('enregistrer/(:num)', 'Accounts::save/$1', ['filter' => 'csrf']);
        $routes->post('supprimer/(:num)', 'Accounts::delete/$1', ['filter' => 'csrf']);
    });

    $routes->get('users', 'Accounts::index', ['filter' => 'backoffice:accounts.manage']);
    $routes->group('profil', ['filter' => 'backoffice:accounts.manage'], static function ($routes) {
        $routes->get('/', 'Profiles::index');
        $routes->get('nouveau', 'Profiles::create');
        $routes->get('modifier/(:segment)', 'Profiles::edit/$1');
        $routes->post('enregistrer', 'Profiles::save', ['filter' => 'csrf']);
        $routes->post('enregistrer/(:segment)', 'Profiles::save/$1', ['filter' => 'csrf']);
        $routes->post('supprimer/(:segment)', 'Profiles::delete/$1', ['filter' => 'csrf']);
    });

    $routes->post('site/supprimer/(:num)', 'Editorial::delete/$1', ['filter' => ['backoffice:portal.publish', 'csrf']]);

    $routes->group('site', ['filter' => 'backoffice:portal.edit'], static function ($routes) {
        $routes->get('/', 'Editorial::index');
        $routes->get('liste/(:segment)', 'Editorial::index/$1');
        $routes->get('nouveau/(:segment)', 'Editorial::create/$1');
        $routes->get('modifier/(:num)', 'Editorial::edit/$1');
        $routes->post('enregistrer/(:segment)', 'Editorial::save/$1', ['filter' => 'csrf']);
        $routes->post('enregistrer/(:segment)/(:num)', 'Editorial::save/$1/$2', ['filter' => 'csrf']);
    });
});
