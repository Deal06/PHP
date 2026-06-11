<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] != 1) {
    header('Location: ../home.php');
    exit;
}

include "../db.php";

$message = "";
$messageType = "";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    die("Ungültige ID");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $benutzername = $_POST["benutzername"];
    $name = $_POST["name"];
    $vorname = $_POST["vorname"];
    $email = $_POST["email"];

    if (empty($benutzername) || empty($name) || empty($vorname) || empty($email)) {
        $message = "Alle Felder müssen ausgefüllt werden!";
        $messageType = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Bitte geben Sie eine gültige E-Mail-Adresse ein!";
        $messageType = "error";
    } else {
        $stmt = $pdo->prepare("UPDATE benutzer SET benutzername = ?, name = ?, vorname = ?, email = ? WHERE id = ?");
        try {
            $stmt->execute([$benutzername, $name, $vorname, $email, $id]);
            $message = "Kunde erfolgreich aktualisiert!";
            $messageType = "success";
        } catch (PDOException $e) {
            $message = "Fehler beim Aktualisieren: " . $e->getMessage();
            $messageType = "error";
        }
    }
}

// Daten laden
$stmt = $pdo->prepare("SELECT * FROM benutzer WHERE id = ?");
$stmt->execute([$id]);
$kunde = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$kunde) {
    die("Kunde nicht gefunden");
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kunde bearbeiten - Admin</title>
    <link rel="stylesheet" href="../Katalog/katalog.css">
    <link rel="stylesheet" href="kunden.css">
</head>
<body>
    <div class="hintergrund"><h1><i>Kunde bearbeiten</i></h1></div>

    <div class="nav">
    <div class="formular">
        <?php if (!empty($message)): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        <form action="editKunde.php?id=<?php echo $id; ?>" method="POST">
            <div class="form-field">
                <label for="benutzername">Benutzername</label>
                <input type="text" id="benutzername" name="benutzername" value="<?php echo htmlspecialchars($kunde['benutzername']); ?>" required>
            </div>
            <div class="form-field">
                <label for="name">Nachname</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($kunde['name']); ?>" required>
            </div>
            <div class="form-field">
                <label for="vorname">Vorname</label>
                <input type="text" id="vorname" name="vorname" value="<?php echo htmlspecialchars($kunde['vorname']); ?>" required>
            </div>
            <div class="form-field">
                <label for="email">E-Mail</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($kunde['email']); ?>" required>
            </div>
            <button type="submit">Kunde aktualisieren</button>
            <a href="kunden.php" class="back-link">Zurück zur Kundenliste</a>
        </form>
    </div>
    </div>
</body>
</html>