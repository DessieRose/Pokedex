<?php

declare(strict_types=1);

namespace App\Http;

use App\Exceptions\NotFoundHttpException;
use Exception;

class Router
{

    protected array $routes = [];

    public function define(array $routes): void
    {
        $this->routes = $routes;
    }

    public function direct(string $uri): string
    {
        if (array_key_exists($uri, $this->routes)) {
            return $this->routes[$uri];
        }

        throw new NotFoundHttpException("No route defined for this URI: {$uri}");
    }

}