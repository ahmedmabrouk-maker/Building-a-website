<?php

// Start session
session_start();

// Autoload (manual for now)
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/Router.php';
require_once __DIR__ . '/../src/Session.php';
require_once __DIR__ . '/../src/View.php';
require_once __DIR__ . '/../src/helpers.php';

// Router
$router = new Router();

// Load routes
require_once __DIR__ . '/../src/routes.php';

// Dispatch
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
