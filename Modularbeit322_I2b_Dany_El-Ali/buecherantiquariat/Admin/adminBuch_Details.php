<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] != 1) {
    header('Location: ../home.php');
    exit;
}

include "../db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Ungültige ID");
}

$id = (int)$_GET['id'];

$sql = "SELECT * FROM buecher WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();

$buch = $stmt->fetch();

if (!$buch) {
    die("Buch nicht gefunden");
}

// Bearbeitung speichern
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nummer = $_POST['nummer'];
    $katalog = $_POST['katalog'];
    $title = $_POST['Title'];
    $kategorie = $_POST['kategorie'];
    $verkauft = $_POST['verkauft'];
    $kaufer = $_POST['kaufer'];
    $autor = $_POST['autor'];
    $beschreibung = $_POST['Beschreibung'];
    $verfasser = $_POST['verfasser'];
    $zustand = $_POST['zustand'];

    $update_sql = "UPDATE buecher SET nummer = ?, katalog = ?, Title = ?, kategorie = ?, verkauft = ?, kaufer = ?, autor = ?, Beschreibung = ?, verfasser = ?, zustand = ? WHERE id = ?";
    $update_stmt = $pdo->prepare($update_sql);
    $update_stmt->execute([$nummer, $katalog, $title, $kategorie, $verkauft, $kaufer, $autor, $beschreibung, $verfasser, $zustand, $id]);

    // Buch neu laden
    $stmt->execute();
    $buch = $stmt->fetch();

    $message = "Buch erfolgreich aktualisiert!";
}

// Buch löschen
if (isset($_GET['delete'])) {
    $delete_sql = "DELETE FROM buecher WHERE id = ?";
    $delete_stmt = $pdo->prepare($delete_sql);
    $delete_stmt->execute([$id]);
    header("Location: adminKatalog.php");
    exit;
}

$edit_mode = isset($_GET['edit']);
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Buch Details</title>
    <link rel="stylesheet" href="../Katalog/katalog.css">
    <link rel="stylesheet" href="adminBuch_Details.css">
</head>
<body>
    <div class="hintergrund">
        <h1><i><?php echo htmlspecialchars($buch['Title']);?></i></h1>
    </div>

    <div class="buch-details-outer">
        <div class="buch-details-inner">
            <div class="buch-details-cover">
                <div>Buchcover</div>
            </div>
            <div class="buch-details-content">
                <h2 class="buch-details-h2">Buch Details</h2>
                <div class="edit-icon">
                    <a href="?id=<?php echo $id; ?>&edit=1">
                        <img src="../pics/bearbeiten.png" alt="Bearbeiten" style="width: 30px; height: 30px;">
                    </a>
                    <a href="?id=<?php echo $id; ?>&delete=1" onclick="return confirm('Bist du sicher, dass du dieses Buch löschen möchtest?');">
                        <img src="../pics/löschen.png" alt="Löschen" style="width: 30px; height: 30px;">
                    </a>
                </div>
                <?php if (isset($message)): ?>
                    <p style="color: green;"><?php echo htmlspecialchars($message); ?></p>
                <?php endif; ?>
                <?php if ($edit_mode): ?>
                    <form method="POST" action="?id=<?php echo $id; ?>">
                        <table class="buch-details-table">
                            <tr>
                                <td>Nummer:</td>
                                <td><input type="text" name="nummer" value="<?php echo htmlspecialchars($buch['nummer']); ?>" required></td>
                            </tr>
                            <tr>
                                <td>Katalog:</td>
                                <td><input type="text" name="katalog" value="<?php echo htmlspecialchars($buch['katalog']); ?>" required></td>
                            </tr>
                            <tr>
                                <td>Titel:</td>
                                <td><input type="text" name="Title" value="<?php echo htmlspecialchars($buch['Title']); ?>" required></td>
                            </tr>
                            <tr>
                                <td>Kategorie:</td>
                                <td><input type="text" name="kategorie" value="<?php echo htmlspecialchars($buch['kategorie']); ?>" required></td>
                            </tr>
                            <tr>
                                <td>Verkauft:</td>
                                <td><input type="text" name="verkauft" value="<?php echo htmlspecialchars($buch['verkauft']); ?>" required></td>
                            </tr>
                            <tr>
                                <td>Käufer:</td>
                                <td><input type="text" name="kaufer" value="<?php echo htmlspecialchars($buch['kaufer']); ?>" required></td>
                            </tr>
                            <tr>
                                <td>Autor:</td>
                                <td><input type="text" name="autor" value="<?php echo htmlspecialchars($buch['autor']); ?>" required></td>
                            </tr>
                            <tr>
                                <td>Beschreibung:</td>
                                <td><textarea name="Beschreibung" rows="4" required><?php echo htmlspecialchars($buch['Beschreibung']); ?></textarea></td>
                            </tr>
                            <tr>
                                <td>Verfasser:</td>
                                <td><input type="text" name="verfasser" value="<?php echo htmlspecialchars($buch['verfasser']); ?>" required></td>
                            </tr>
                            <tr>
                                <td>Zustand:</td>
                                <td><input type="text" name="zustand" value="<?php echo htmlspecialchars($buch['zustand']); ?>" required></td>
                            </tr>
                        </table>
                        <div class="buch-details-back">
                            <button type="submit" class="buch-details-back-link">Speichern</button>
                            <a href="?id=<?php echo $id; ?>" class="buch-details-back-link">Abbrechen</a>
                        </div>
                    </form>
                <?php else: ?>
                    <table class="buch-details-table">
                        <tr>
                            <td>Nummer:</td>
                            <td><?php echo htmlspecialchars($buch['nummer']); ?></td>
                        </tr>
                        <tr>
                            <td>Katalog:</td>
                            <td><?php echo htmlspecialchars($buch['katalog']); ?></td>
                        </tr>
                        <tr>
                            <td>Titel:</td>
                            <td><?php echo htmlspecialchars($buch['Title']); ?></td>
                        </tr>
                        <tr>
                            <td>Kategorie:</td>
                            <td><?php echo htmlspecialchars($buch['kategorie']); ?></td>
                        </tr>
                        <tr>
                            <td>Verkauft:</td>
                            <td><?php echo htmlspecialchars($buch['verkauft']); ?></td>
                        </tr>
                        <tr>
                            <td>Käufer:</td>
                            <td><?php echo htmlspecialchars($buch['kaufer']); ?></td>
                        </tr>
                        <tr>
                            <td>Autor:</td>
                            <td><?php echo htmlspecialchars($buch['autor']); ?></td>
                        </tr>
                        <tr>
                            <td>Beschreibung:</td>
                            <td><?php echo htmlspecialchars($buch['Beschreibung']); ?></td>
                        </tr>
                        <tr>
                            <td>Verfasser:</td>
                            <td><?php echo htmlspecialchars($buch['verfasser']); ?></td>
                        </tr>
                        <tr>
                            <td>Zustand:</td>
                            <td><?php echo htmlspecialchars($buch['zustand']); ?></td>
                        </tr>
                    </table>
                    <div class="buch-details-back">
                        <a href="adminKatalog.php" class="buch-details-back-link">Zurück zum Admin-Katalog</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>