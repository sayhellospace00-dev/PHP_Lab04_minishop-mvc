<?php
$router->get('/',                        [HomeController::class, 'index']);
$router->get('/products',                [ProductController::class, 'index']);
$router->get('/products/{id}',           [ProductController::class, 'show']);

