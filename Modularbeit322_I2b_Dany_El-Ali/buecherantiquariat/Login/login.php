<?php
session_start();
require_once "../db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    // Benutzer suchen
    $stmt = $pdo->prepare("SELECT * FROM benutzer WHERE benutzername = ?");
    $stmt->execute([$username]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Passwort prüfen
    if ($user && password_verify($password, $user["passwort"])) {

        $_SESSION["user"] = $user["benutzername"];
        $_SESSION["admin"] = $user["admin"];

        // Prüfen ob Admin = 1
        if ($user["admin"] == 1) {

            header("Location: ../Admin/adminHome.php");
            exit;

        } else {

            header("Location: ../home.html");
            exit;
        }

    } else {

        $error = "Falscher Benutzername oder Passwort!";
    }
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bücher Antiquariat</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="hintergrund">
        <div class="loginBG">
            <div class="login-header">
                <h2>Willkommen zurück</h2>
                <p>Bitte melde dich an, um deine Buchauswahl zu sehen.</p>
                <?php if (isset($error)): ?>
                    <div class="error-message">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
            </div>
            <form action="login.php" method="POST">
                <div class="form-field">
                    <label for="username">Benutzername</label>
                    <input type="text" id="username" name="username" placeholder="Benutzername" required>
                </div>
                <div class="form-field">
                    <label for="password">Passwort</label>
                    <input type="password" id="password" name="password" placeholder="Passwort" required>
                </div>
                <div class="help-links">
                    <a href="../Registrate/registrate.php" class="text-link">Noch kein Account?</a>
                    <a href="../PasswortÄndern/passwort.php" class="text-link">Passwort ändern?</a>
                </div>
                <button type="submit">Einloggen</button>
            </form>
            <div class="login-footer">
                <a class="back-link" href="../home.html">Zurück zur Startseite</a>
                <button type="button" class="back-button" onclick="history.back();">Zurück</button>
            </div>
        </div>
    </div>
</body>
</html>