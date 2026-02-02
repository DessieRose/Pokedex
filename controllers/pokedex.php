<?php

declare(strict_types=1);

use App\Pokemon;

$rawPokemons = $database->select()->from('pokemon')->get();

$pokemons = array_map(function ($item) {
    return new Pokemon((int) $item->id, $item->name);
}, $rawPokemons);

require view('pokedex');
