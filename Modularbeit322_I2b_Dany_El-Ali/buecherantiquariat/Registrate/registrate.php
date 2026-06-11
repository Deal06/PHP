<?php
require_once "../db.php";

$message = "";
$messageType = ""; // "error" oder "success"

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $benutzername = $_POST["benutzername"];
    $name = $_POST["name"];
    $vorname = $_POST["vorname"];
    $email = $_POST["email"];
    $password = $_POST["passwort"];
    $confirm = $_POST["confirm_password"];

    // Passwort prüfen
    if ($password !== $confirm) {
        $message = "Passwörter stimmen nicht überein!";
        $messageType = "error";
    } elseif (empty($benutzername) || empty($name) || empty($vorname) || empty($email) || empty($password)) {
        $message = "Alle Felder müssen ausgefüllt werden!";
        $messageType = "error";
    } elseif (strlen($password) < 8) {
        $message = "Das Passwort muss mindestens 8 Zeichen lang sein!";
        $messageType = "error";
    } elseif (strlen($benutzername) > 45) {
        $message = "Der Benutzername darf maximal 45 Zeichen lang sein!";
        $messageType = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Bitte geben Sie eine gültige E-Mail-Adresse ein!";
        $messageType = "error";
    } else {
        // Prüfen, ob Benutzername bereits existiert
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM benutzer WHERE benutzername = ?");
        $stmt->execute([$benutzername]);
        if ($stmt->fetchColumn() > 0) {
            $message = "Dieser Benutzername ist bereits vergeben!";
            $messageType = "error";
        } else {
            // Passwort sichern (WICHTIG!)
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // SQL INSERT
            $stmt = $pdo->prepare("
                INSERT INTO benutzer
                (benutzername, name, vorname, email, passwort)
                VALUES (?, ?, ?, ?, ?)
            ");

            try {
                $stmt->execute([
                    $benutzername,
                    $name,
                    $vorname,
                    $email,
                    $hashedPassword
                ]);
                $message = "Registrierung erfolgreich! Sie können sich jetzt anmelden.";
                $messageType = "success";
            } catch (PDOException $e) {
                $message = "Fehler bei der Registrierung: " . $e->getMessage();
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
    <link rel="stylesheet" href="registrate.css">
    <title>Registrieren - Bücher Antiquariat</title>
</head>
<body>
    <div class="hintergrund">
        <div class="loginBG">
            <div class="login-header">
                <h2>Neuen Account erstellen</h2>
                <p>Wähle deine Daten und werde Teil unseres Antiquariats.</p>
                <?php if (!empty($message)): ?>
                    <div class="message <?php echo $messageType; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>
            </div>
            <form action="registrate.php" method="POST">
                <div class="form-field radio-group">
                </div>
                <div class="form-field">
                    <label for="benutzername">Benutzername</label>
                    <input type="text" id="benutzername" name="benutzername" placeholder="Benutzername" required>
                </div>
                <div class="form-field">
                    <label for="name">Nachname</label>
                    <input type="text" id="name" name="name" placeholder="Nachname" required>
                </div>
                <div class="form-field">
                    <label for="vorname">Vorname</label>
                    <input type="text" id="vorname" name="vorname" placeholder="Vorname" required>
                </div>
                <div class="form-field">
                    <label for="email">E-Mail</label>
                    <input type="email" id="email" name="email" placeholder="E-Mail" required>
                </div>
                <div class="form-field">
                    <label for="passwort">Passwort</label>
                    <input type="password" id="passwort" name="passwort" placeholder="Passwort" required>
                </div>
                <div class="form-field">
                    <label for="confirm-password"></label>
                    <input type="password" id="confirm-password" name="confirm_password" placeholder="Passwort wiederholen" required>
                </div>
                <button type="submit">Registrieren</button>
            </form>
            <div class="login-footer">
                <a class="text-link" href="../Login/login.php">Bereits ein Account?</a>
                <div class="bottom-actions">
                    <a class="back-link" href="../home.html">Zurück zur Startseite</a>
                    <button type="button" class="back-button" onclick="history.back();">Zurück</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>