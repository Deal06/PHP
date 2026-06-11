<?php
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buch Details</title>
    <link rel="stylesheet" href="../Katalog/katalog.css">
    <link rel="stylesheet" href="buch_details.css">
</head>
<body>
    <div class="hintergrund"><h1><i><?php echo $buch['Title'];?></i></h1></div>


        <div class="buch-details-outer">
            <div class="buch-details-inner">
                <div class="buch-details-cover">
                    <div>Buchcover</div>
                </div>
                <div class="buch-details-content">
                    <h2 class="buch-details-h2">Buch Details</h2>
                    <table class="buch-details-table">
                        <tr>
                            <td>Nummer:</td>
                            <td><?php echo $buch['nummer']; ?></td>
                        </tr>
                        <tr>
                            <td>Katalog:</td>
                            <td><?php echo $buch['katalog']; ?></td>
                        </tr>
                        <tr>
                            <td>Titel:</td>
                            <td><?php echo $buch['Title']; ?></td>
                        </tr>
                        <tr>
                            <td>Kategorie:</td>
                            <td><?php echo $buch['kategorie']; ?></td>
                        </tr>
                        <tr>
                            <td>Verkauft:</td>
                            <td><?php echo $buch['verkauft']; ?></td>
                        </tr>
                        <tr>
                            <td>Käufer:</td>
                            <td><?php echo $buch['kaufer']; ?></td>
                        </tr>
                        <tr>
                            <td>Autor:</td>
                            <td><?php echo $buch['autor']; ?></td>
                        </tr>
                        <tr>
                            <td>Beschreibung:</td>
                            <td><?php echo $buch['Beschreibung']; ?></td>
                        </tr>
                        <tr>
                            <td>Verfasser:</td>
                            <td><?php echo $buch['verfasser']; ?></td>
                        </tr>
                        <tr>
                            <td>Zustand:</td>
                            <td><?php echo $buch['zustand']; ?></td>
                        </tr>
                    </table>
                    <div class="buch-details-back">
                        <a href="../Katalog/katalog.php" class="buch-details-back-link">Zurück zum Katalog</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>