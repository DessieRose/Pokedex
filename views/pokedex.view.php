<h1>Pokédex</h1>

<ul>
    <?php foreach ($pokemons as $pokemon) : ?>
        <li>
            <a href="/pokemon?id=<?= $pokemon->id; ?>">
                <?= $pokemon->name; ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>