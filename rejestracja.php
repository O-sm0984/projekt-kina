
<?php
require_once "polaczenie.php";

$wynik = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $imie = trim($_POST["imie"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $haslo = $_POST["haslo"] ?? "";
    if (
        strlen($imie) < 3 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($haslo) < 8
    ) {
        $wynik = "Sprawdź poprawność danych. Hasło musi mieć minimum 8 znaków.";
    } else {
        $sprawdzenie = $polaczenie->prepare(
            "SELECT id FROM uzytkownicy WHERE email = ?"
        );
        $sprawdzenie->execute([$email]);

        if ($sprawdzenie->fetch()) {
            $wynik = "Konto z tym adresem e-mail już istnieje.";
        } else {
            $hashHasla = password_hash($haslo, PASSWORD_DEFAULT);
            $zapytanie = $polaczenie->prepare(
                "INSERT INTO uzytkownicy (imie, email, haslo)
                 VALUES (?, ?, ?)"
            );
            $zapytanie->execute([$imie, $email, $hashHasla]);
            $wynik = "Konto zostało utworzone!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Rejestracja - Kino</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Rejestracja</h1>

    <form method="POST">
        <label>Imię</label>
        <input type="text" name="imie" required>
        <label>Adres e-mail</label>
        <input type="email" name="email" required>
        <label>Hasło (minimum 8 znaków)</label>
        <input type="password" name="haslo"
               minlength="8" required>
        <button type="submit">Zarejestruj się</button>
    </form>

    <p><?php echo htmlspecialchars($wynik); ?></p>

</body>
</html>
