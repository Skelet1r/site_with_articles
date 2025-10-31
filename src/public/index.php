<?php

require __DIR__ . '/../vendor/autoload.php';

$router = new App\Router();

$router
	->get('/', [App\Classes\Home::class, 'index']); 

echo $router->resolve($_SERVER['REQUEST_URI'], strtolower($_SERVER['REQUEST_METHOD']));