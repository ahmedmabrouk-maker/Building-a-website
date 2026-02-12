<?php

require_once __DIR__ . '/Controllers/AuthController.php';
require_once __DIR__ . '/Controllers/JobController.php';
require_once __DIR__ . '/Controllers/DashboardController.php';

$authController = new AuthController();
$jobController = new JobController();
$dashboardController = new DashboardController();

$router->get('/', function() {
    view('home');
});

// Auth Routes
$router->get('/login', [$authController, 'login']);
$router->post('/login', [$authController, 'login']);
$router->get('/register', [$authController, 'register']);
$router->post('/register', [$authController, 'register']);
$router->get('/logout', [$authController, 'logout']);

// Job Routes
$router->get('/jobs', [$jobController, 'index']);
$router->get('/jobs/create', [$jobController, 'create']);
$router->post('/jobs/create', [$jobController, 'create']);
$router->get('/job/{slug}', [$jobController, 'show']);
$router->get('/job/{slug}/apply', [$jobController, 'apply']);
$router->post('/job/{slug}/apply', [$jobController, 'apply']);

// Dashboard
$router->get('/dashboard', [$dashboardController, 'index']);
