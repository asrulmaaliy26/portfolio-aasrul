<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'PortfolioController::index');
$routes->get('vanilla', 'PortfolioController::index');

// Unified Polyglot API Contract (PHP CI4 Engine)
$routes->group('api/php', ['namespace' => 'App\Controllers\Api'], static function ($routes) {
    $routes->get('health', 'PortfolioApiController::health');
    $routes->get('portfolio', 'PortfolioApiController::bundle');
    $routes->get('profile', 'PortfolioApiController::profile');
    $routes->get('projects', 'PortfolioApiController::projects');
    $routes->get('skills', 'PortfolioApiController::skills');
    $routes->get('experiences', 'PortfolioApiController::experiences');
    $routes->post('contact', 'PortfolioApiController::contact');
});
