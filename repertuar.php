
<?php
require_once "polaczenie.php";

$sql = "
    SELECT
        filmy.id,
        filmy.tytul,
        filmy.gatunek,
        seanse.data_seansu,
        seanse.godzina,
        seanse.sala,
        seanse.liczba_miejsc
    FROM filmy
    LEFT JOIN seanse ON filmy.id = seanse.id_filmu
    ORDER BY seanse.data_seansu, seanse.godzina
";

$wynik = $polaczenie->query($sql);

$plakaty = [
    5 => "img/asterix.webp",
    6 => "img/Ebenezer.webp",
    7 => "img/RE.webp",
    8 => "img/struś.webp",
    9 => "img/Lalka.jpg",
    10 => "img/rocky.jpg",
    11 => "img/doom.webp"
];
?>

<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Absolutne Kino - repertuar</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>Repertuar kina</h1>
</header>

<nav>
    <a href="index.html">Strona główna</a>
    <a href="repertuar.php">Repertuar</a>
    <a href="onas.html">O nas</a>
    <a href="galeria.html">Galeria</a>
    <a href="kontakt.html">Kontakt</a>
    <a href="rezerwacja.php">Rezerwacja biletów</a>
</nav>

<main>
    <h2>Dostępne filmy</h2>

    <?php while ($film = $wynik->fetch(PDO::FETCH_ASSOC)): ?>

        <section class="film">

            <h3>
                <?= htmlspecialchars($film["tytul"]) ?>
            </h3>
            <p>
                Gatunek:
                <?= htmlspecialchars($film["gatunek"]) ?>
            </p>
            <img
                src="<?= htmlspecialchars($plakaty[$film["id"]]) ?>"
                alt="<?= htmlspecialchars($film["tytul"]) ?>"
            >

            <?php if ($film["data_seansu"] !== null): ?>

                <p>
                    Data seansu:
                    <?= htmlspecialchars($film["data_seansu"]) ?>
                </p>

                <p>
                    Godzina seansu:
                    <?= htmlspecialchars($film["godzina"]) ?>
                </p>

                <p>
                    Sala: <?= htmlspecialchars($film["sala"]) ?>
                </p>

                <p>
                    Liczba miejsc: <?= htmlspecialchars($film["liczba_miejsc"]) ?>
                </p>

            <?php else: ?>

                <p>Brak zaplanowanych seansów.</p>

            <?php endif; ?>

        </section>

    <?php endwhile; ?>

</main>

<footer>
    <p>Absolutne Kino</p>
</footer>

<script src="js/script.js"></script>

</body>
</html>
