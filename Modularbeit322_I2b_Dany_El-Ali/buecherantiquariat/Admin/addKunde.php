<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] != 1) {
    header('Location: ../home.php');
    exit;
}

include "../db.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $benutzername = $_POST["benutzername"];
    $name = $_POST["name"];
    $vorname = $_POST["vorname"];
    $email = $_POST["email"];
    $password = $_POST["passwort"];
    $confirm = $_POST["confirm_password"];

    if ($password !== $confirm) {
        $message = "Passwörter stimmen nicht überein!";
        $messageType = "error";
    } elseif (empty($benutzername) || empty($name) || empty($vorname) || empty($email) || empty($password)) {
        $message = "Alle Felder müssen ausgefüllt werden!";
        $messageType = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Bitte geben Sie eine gültige E-Mail-Adresse ein!";
        $messageType = "error";
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM benutzer WHERE benutzername = ?");
        $stmt->execute([$benutzername]);
        if ($stmt->fetchColumn() > 0) {
            $message = "Dieser Benutzername ist bereits vergeben!";
            $messageType = "error";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO benutzer (benutzername, name, vorname, email, passwort) VALUES (?, ?, ?, ?, ?)");
            try {
                $stmt->execute([$benutzername, $name, $vorname, $email, $hashedPassword]);
                $message = "Kunde erfolgreich hinzugefügt!";
                $messageType = "success";
            } catch (PDOException $e) {
                $message = "Fehler beim Hinzufügen: " . $e->getMessage();
                $messageType = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neuer Kunde - Admin</title>
    <link rel="stylesheet" href="../Katalog/katalog.css">
    <link rel="stylesheet" href="kunden.css">
</head>
<body>
    <div class="hintergrund"><h1><i>Neuer Kunde</i></h1></div>

    <div class="nav">
    <div class="formular">
        <?php if (!empty($message)): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        <form action="addKunde.php" method="POST">
            <div class="form-field">
                <label for="benutzername">Benutzername</label>
                <input type="text" id="benutzername" name="benutzername" required>
            </div>
            <div class="form-field">
                <label for="name">Nachname</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-field">
                <label for="vorname">Vorname</label>
                <input type="text" id="vorname" name="vorname" required>
            </div>
            <div class="form-field">
                <label for="email">E-Mail</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-field">
                <label for="passwort">Passwort</label>
                <input type="password" id="passwort" name="passwort" required>
            </div>
            <div class="form-field">
                <label for="confirm_password">Passwort wiederholen</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit">Kunde hinzufügen</button>
            <a href="kunden.php" class="back-link">Zurück zur Kundenliste</a>
        </form>
    </div>
    </div>
</body>
</html>