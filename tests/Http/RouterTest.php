<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Http\Router;

class RouterTest extends TestCase {
 
    public function test_route_request(): void {

        $router = new Router();

        $router->define([
            'pokemon' => 'controllers/pokemon.php'
        ]);

        $result = $router->direct('pokemon');

        $this->assertSame('controllers/pokemon.php', $result);
    }

    public function test_route_not_found(): void {

        $router = new Router();

        $this->expectException(\App\Exceptions\NotFoundHttpException::class);

        $router->direct('missing-page');
    }
}