<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] != 1) {
    header('Location: ../home.php');
    exit;
}

include "../db.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    die("Ungültige ID");
}

$message = "";

if (isset($_POST['confirm_delete'])) {
    $stmt = $pdo->prepare("DELETE FROM benutzer WHERE id = ?");
    try {
        $stmt->execute([$id]);
        header("Location: kunden.php");
        exit;
    } catch (PDOException $e) {
        $message = "Fehler beim Löschen: " . $e->getMessage();
    }
}

// Daten laden für Anzeige
$stmt = $pdo->prepare("SELECT benutzername, name, vorname, email FROM benutzer WHERE id = ?");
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
    <title>Kunde löschen - Admin</title>
    <link rel="stylesheet" href="../Katalog/katalog.css">
    <link rel="stylesheet" href="kunden.css">
</head>
<body>
    <div class="hintergrund"><h1><i>Kunde löschen</i></h1></div>

    <div class="nav">
    <div class="formular">
        <h2>Kunde wirklich löschen?</h2>
        <p><strong>Benutzername:</strong> <?php echo htmlspecialchars($kunde['benutzername']); ?></p>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($kunde['name']); ?> <?php echo htmlspecialchars($kunde['vorname']); ?></p>
        <p><strong>E-Mail:</strong> <?php echo htmlspecialchars($kunde['email']); ?></p>
        <?php if (!empty($message)): ?>
            <div class="message error">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        <form action="deleteKunde.php?id=<?php echo $id; ?>" method="POST">
            <button type="submit" name="confirm_delete" class="delete-btn">Ja, löschen</button>
            <a href="kunden.php" class="back-link">Abbrechen</a>
        </form>
    </div>
    </div>
</body>
</html>