<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: logowanie.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Moje konto - Kino</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Witaj, <?php echo htmlspecialchars($_SESSION["imie"]); ?>!</h1>
    <p>Udało ci się zalogować do swojego konta.</p>
    <a href="wylogowanie.php">Wyloguj się</a>
</body>
</html>