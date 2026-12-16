

<?php
$wynik = "";
$cena = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $imie = trim($_POST["imie"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $film = trim($_POST["film"] ?? "");

    $normalne = filter_var($_POST["normalne"] ?? "", FILTER_VALIDATE_INT);
    $ulgowe = filter_var($_POST["ulgowe"] ?? "", FILTER_VALIDATE_INT);

    $dostepneFilmy = [
        "Asteriks i Obeliks",
        "Ebenezer Scrooge",
        "Resident Evil",
        "Struś Pędziwiatr",
        "Lalka",
        "Jestem Rocky",
        "Avengers Doomsday"
    ];

    if (
        strlen($imie) < 3 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !in_array($film, $dostepneFilmy) ||
        $normalne === false || $normalne < 0 ||
        $ulgowe === false || $ulgowe < 0
    ) {
        $wynik = "Błąd! Sprawdź poprawność wpisanych danych.";
    } else {
        $cena = $normalne * 30 + $ulgowe * 22;
        $wynik = "Rezerwacja została przygotowana!";
    }
}
?>


<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rezerwacja biletów</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>Rezerwacja biletów</h1>
</header>

<nav>
    <a href="index.html">Strona główna</a>
    <a href="repertuar.php">Repertuar</a>
    <a href="onas.html">O nas</a>
    <a href="galeria.html">Galeria</a>
    <a href="kontakt.html">Kontakt</a>
    <a href="rezerwacja.php">Rezerwacja biletów</a>
</nav>

<main class="rezerwacja">
    <h2>Dane rezerwacji</h2>

    <form method="POST" class="formularz-rezerwacji">

        <label>Imię i nazwisko</label>
        <input type="text" name="imie" required>

        <label>Adres e-mail</label>
        <input type="email" name="email" required>

        <label>Wybierz film</label>
       <select name="film" required>
    <option value="">Wybierz film</option>
    <option value="Asteriks i Obeliks">Asteriks i Obeliks: Królestwo Nubii</option>
    <option value="Ebenezer Scrooge">Ebenezer Scrooge. Opowieść wigilijna</option>
    <option value="Resident Evil">Resident Evil</option>
    <option value="Struś Pędziwiatr">Struś Pędziwiatr i zemsta Kojota</option>
    <option value="Lalka">Lalka</option>
    <option value="Jestem Rocky">Jestem Rocky</option>
    <option value="Avengers Doomsday">Avengers: Doomsday</option>
</select>

        <h2>Wybór biletów</h2>

        <label>Bilety normalne (30 zł)</label>
        <input type="number" name="normalne" min="0" value="0" required>
        <label>Bilety ulgowe (22 zł)</label>
        <input type="number" name="ulgowe" min="0" value="0" required>

        <button type="submit">Oblicz cenę i przygotuj rezerwację</button>

    </form>

    <?php if ($wynik !== ""): ?>
        <div class="wynik-rezerwacji">
            <h2><?php echo htmlspecialchars($wynik); ?></h2>

            <?php if ($cena >= 0 && $wynik == "Rezerwacja została przygotowana!"): ?>
                <h3>Łączna cena: <?php echo $cena; ?> zł</h3>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</main>

</body>
</html>
