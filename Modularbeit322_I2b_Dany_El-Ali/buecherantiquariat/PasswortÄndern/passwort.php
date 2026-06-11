<?php
require_once "../db.php";

$message = "";
$messageType = ""; // "error" oder "success"

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = $_POST["username"];
    $oldPassword = $_POST["old_password"];
    $newPassword = $_POST["new_password"];
    $confirmPassword = $_POST["confirm_password"];

    // 1. neues Passwort prüfen
    if ($newPassword !== $confirmPassword) {
        $message = "Neue Passwörter stimmen nicht überein!";
        $messageType = "error";
    } else {
        // 2. User holen
        $stmt = $pdo->prepare("SELECT * FROM benutzer WHERE benutzername = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $message = "Benutzer nicht gefunden!";
            $messageType = "error";
        } else {
            // 3. altes Passwort prüfen
            if (!password_verify($oldPassword, $user["passwort"])) {
                $message = "Altes Passwort ist falsch!";
                $messageType = "error";
            } else {
                // 4. neues Passwort hashen
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

                // 5. Update in DB
                $stmt = $pdo->prepare("
                    UPDATE benutzer
                    SET passwort = ?
                    WHERE benutzername = ?
                ");

                if ($stmt->execute([$hashedPassword, $username])) {
                    $message = "Passwort erfolgreich geändert!";
                    $messageType = "success";
                } else {
                    $message = "Fehler beim Ändern des Passworts!";
                    $messageType = "error";
                }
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
    <link rel="stylesheet" href="passwort.css">
    <title>Passwort ändern - Bücher Antiquariat</title>
</head>
<body>
    <div class="hintergrund">
        <div class="loginBG">
            <div class="login-header">
                <h2>Passwort ändern</h2>
                <p>Gib deine Daten ein, um ein neues Passwort festzulegen.</p>
                <?php if (!empty($message)): ?>
                    <div class="message <?php echo $messageType; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>
            </div>
            <form action="passwort.php" method="POST">
                <div class="form-field">
                    <label for="username"></label>
                    <input type="text" id="username" name="username" placeholder="Benutzername" required>
                </div>
                <div class="form-field">
                    <label for="old-password"></label>
                    <input type="password" id="old-password" name="old_password" placeholder="Altes Passwort" required>
                </div>
                <div class="form-field">
                    <label for="new-password"></label>
                    <input type="password" id="new-password" name="new_password" placeholder="Neues Passwort" required>
                </div>
                <div class="form-field">
                    <label for="confirm-password"></label>
                    <input type="password" id="confirm-password" name="confirm_password" placeholder="Neues Passwort wiederholen" required>
                </div>
                <button type="submit">Passwort ändern</button>
            </form>
            <div class="login-footer">
                <div class="bottom-actions">
                    <a class="back-link" href="../home.html">Zurück zur Startseite</a>
                    <button type="button" class="back-button" onclick="history.back();">Zurück</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>