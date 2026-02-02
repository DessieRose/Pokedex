<?php

declare(strict_types=1);

namespace App\Http;

class Request
{
    public static function uri(): string
    {
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        return trim($path, '/');
    }
}
