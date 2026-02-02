<?php

declare(strict_types=1);

use App\Pokemon;

$id = $_GET['id'] ?? null;

$item = $database->select()->from('pokemon')->where('id', '=', $id)->first();

if (!$item) {
    die('Pokemon not found.');
}

$pokemon = new Pokemon((int) $item->id, $item->name);

require view('pokemon');
