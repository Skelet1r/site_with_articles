<?php

require __DIR__ . '/../vendor/autoload.php';

session_start();

define('VIEW_PATH', __DIR__ . '/../Views');

$router = new App\Router();

$router
	->get('/', [App\Controllers\HomeController::class, 'index'])
	->get('/register', [App\Controllers\UserController::class, 'register']);

echo $router->resolve($_SERVER['REQUEST_URI'], strtolower($_SERVER['REQUEST_METHOD']));