
<?php

$host = "localhost";
$baza = "kino";
$uzytkownik = "TWOJ_UZYTKOWNIK";
$haslo = "TWOJE_HASLO";

try {
    $polaczenie = new PDO(
        "mysql:host=$host;dbname=$baza;charset=utf8mb4",
        $uzytkownik,
        $haslo
    );

    $polaczenie->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    die("Błąd połączenia z bazą danych.");
}

?>
