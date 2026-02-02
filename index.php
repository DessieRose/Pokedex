<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap.php';

use App\Database\Connection;
use App\Database\QueryBuilder;
use App\Http\Router;
use App\Http\Request;
use App\Exceptions\NotFoundHttpException;

$router = new Router();

$router->define([
    '' => 'controllers/pokedex.php',
    'pokemon' => 'controllers/pokemon.php',
    // 'about' => 'controllers/about.php',
]);


$database = new QueryBuilder(
    Connection::make(
        $config['driver'],
        $config['host'],
        $config['database'],
        $config['username'],
        $config['password']
    )
);

try {
    require $router->direct(Request::uri());

} catch (NotFoundHttpException $e) {

    http_response_code(404);
    require view('404');
}
