<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Http\Request;


class RequestTest extends TestCase {
 
    public function test_get_uri(): void
    {
        $_SERVER['REQUEST_URI'] = '/pokemon/list?type=fire';

        $this->assertSame('pokemon/list', Request::uri());

    }
}