<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->post("connexion", "Client::login_jwt");

$routes->group('', ['filter' => 'jwt'], function($routes) {
    $routes->get("mes-rservations", "Reservation::mesReservations");
});

