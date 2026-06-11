<?php
session_start();
include "../db.php";

// Hole alle unterschiedlichen Zustände
$zustand_sql = "SELECT DISTINCT zustand FROM buecher WHERE zustand IS NOT NULL AND zustand != '' ORDER BY zustand";
$zustand_stmt = $pdo->query($zustand_sql);
$zustaende = $zustand_stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filter Bücher</title>
    <link rel="stylesheet" href="filter.css">
</head>
<body>

<div class="hintergrund">
    <h1><i>Filter</i></h1>
</div>

<div class="filter-seite">
    <div class="filter-container">
        <h2 class="filter-title">Bücher filtern</h2>
        
        <form method="GET" action="<?php echo isset($_SESSION['admin']) && $_SESSION['admin'] == 1 ? '../Admin/adminKatalog.php' : '../Katalog/katalog.php'; ?>">

            <div class="form-group">
                <label for="titel">Titel:</label>
                <input type="text" name="titel" id="titel">
            </div>

            <div class="form-group">
                <label for="autor">Autor:</label>
                <input type="text" name="autor" id="autor">
            </div>

            <div class="form-group">
                <label for="jahrgang">Jahrgang:</label>
                <input type="text" name="jahrgang" id="jahrgang">
            </div>

            <div class="form-group">
                <label for="katalognummer">Katalognummer:</label>
                <input type="text" name="katalognummer" id="katalognummer">
            </div>

            <div class="form-group">
                <label for="zustand">Zustand:</label>
                <select name="zustand" id="zustand">
                    <option value="">-- Alle Zustände --</option>
                    <?php foreach ($zustaende as $zustand): ?>
                        <option value="<?php echo htmlspecialchars($zustand); ?>">
                            <?php echo htmlspecialchars($zustand); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="button-group">
                <button type="submit" class="btn-filter">Filtern</button>
                <a onclick="history.back();" class="btn-back">Zurück</a>
            </div>

        </form>
    </div>
</div>

</body>
</html>