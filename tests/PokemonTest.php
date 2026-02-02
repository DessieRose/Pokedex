<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Pokemon;
// namespace tests;

class PokemonTest extends TestCase {

    public function test_create_pokemon(): void
    {
        $pokemon = new Pokemon(1, 'Charizard');

        $this->assertSame(1, $pokemon->id);

        $this->assertSame('Charizard', $pokemon->name);

        $expectedUrl = 'https://img.pokemondb.net/sprites/bank/normal/charizard.png';
        $this->assertSame($expectedUrl, $pokemon->getImageUrl());
    }

}