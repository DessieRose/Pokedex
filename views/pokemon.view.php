<a href="/">← Back to Pokédex</a>

<h1><?= $pokemon->name; ?></h1>
    
<img src="<?= $pokemon->getImageUrl(); ?>" alt="<?= $pokemon->name; ?>" style="width: 200px;">

    <p>This is Pokémon #<?= $pokemon->id; ?> in the database.</p>

