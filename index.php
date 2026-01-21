<?php
require_once "./server.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php-dischi-json</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* stile personalizzato */
        body {
            background-color: #1d2d3c;
            /* Blu scuro di sfondo */
        }

        .my-card {
            background-color: #111d27;
            /* Sfondo card più scuro */
            border: none;
            height: 100%;
            /* transition rende il cambiamento fluido anzichè istantaneo */
            transition: transform 0.2s;
        }

        .my-card:hover {
            /* ridimensionare forma e posizione dell'oggetto con transform, scale(1) dimensione originale 100%. qui applichiamo il cambiamento quando il mouse è sopra */
            transform: scale(1.05);
            cursor: pointer;
        }
    </style>
</head>

<body>
    <header class="bg-black py-3 mb-5">
        <div class="container">
            <img src="https://upload.wikimedia.org/wikipedia/commons/1/19/Spotify_logo_without_text.svg" alt="Logo" width="40">
        </div>
    </header>

    <main class="container">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

            <?php foreach ($dischi_array as $disco) : ?>
                <div class="col">
                    <div class="card my-card text-white text-center p-3">
                        <img src="<?php echo $disco["cover"]; ?>" class="card-img-top img-fluid rounded mb-3" alt="cover">

                        <div class="card-body p-0">
                            <h5 class="card-title fw-bold"><?php echo $disco["titolo"]; ?></h5>
                            <p class="card-text text-secondary mb-1"><?php echo $disco["artista"]; ?></p>
                            <p class="card-text fw-bold"><?php echo $disco["anno"]; ?></p>
                            <p class="card-text text-secondary mb-1"><?php echo $disco["genere"]; ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>



        <section class="container my-5 p-4 rounded shadow" style="background-color: #111d27;">
            <h2 class="text-white mb-4">Aggiungi un nuovo brano</h2>

            <form action="server.php" method="POST" class="row g-3">
                <div class="col-md-6">
                    <label for="titolo" class="form-label text-white">Titolo</label>
                    <input type="text" class="form-control bg-dark text-white border-secondary" id="titolo" name="titolo" placeholder="Es: Bohemian Rhapsody" required>
                </div>

                <div class="col-md-6">
                    <label for="artista" class="form-label text-white">Artista</label>
                    <input type="text" class="form-control bg-dark text-white border-secondary" id="artista" name="artista" placeholder="Es: Queen" required>
                </div>

                <div class="col-md-6">
                    <label for="anno" class="form-label text-white">Anno</label>
                    <input type="number" class="form-control bg-dark text-white border-secondary" name="anno" id="anno" placeholder="Es: 1975">
                </div>

                <div class="col-md-6">
                    <label for="genere" class="form-label text-white">Genere</label>
                    <input type="text" class="form-control bg-dark text-white border-secondary" id="genere" name="genere" placeholder="Es: Rock">
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-success px-4 fw-bold">Salva Brano</button>
                </div>
            </form>
        </section>




    </main>

</body>

</html>