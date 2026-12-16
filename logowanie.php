
<?php
setcookie("ostatni_email", $_COOKIE["ostatni_email"] ?? "", time() + 3600, "/");
session_start();
require_once "polaczenie.php";

$wynik = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? "");
    setcookie("ostatni_email", $email, time() + 86400, "/");
    $haslo = $_POST["haslo"] ?? "";
    $zapytanie = $polaczenie->prepare(
        "SELECT id, imie, email, haslo
         FROM uzytkownicy
         WHERE email = ?"
    );

    $zapytanie->execute([$email]);
    $uzytkownik = $zapytanie->fetch(PDO::FETCH_ASSOC);

    if ($uzytkownik && password_verify($haslo, $uzytkownik["haslo"])) {

        session_regenerate_id(true);

        $_SESSION["id"] = $uzytkownik["id"];
        $_SESSION["imie"] = $uzytkownik["imie"];

        header("Location: konto.php");
        exit;

    } else {
        $wynik = "Nieprawidłowy e-mail lub hasło.";
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Logowanie - Kino</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Logowanie</h1>
    <form method="POST">
        <label>Adres e-mail</label>
        <input type="email" name="email"
        value="<?php echo htmlspecialchars($_COOKIE["ostatni_email"] ?? ""); ?>"
        required>
        <label>Hasło</label>
        <input type="password" name="haslo" required>

        <button type="submit">Zaloguj się</button>
    </form>
    <p><?php echo htmlspecialchars($wynik); ?></p>
</body>
</html>
