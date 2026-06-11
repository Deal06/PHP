<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sortieren Bücher</title>
    <link rel="stylesheet" href="../Katalog/katalog.css">
    <link rel="stylesheet" href="sortieren.css">
</head>
<body>
    <div class="hintergrund"><h1><i>Sortieren</i></h1></div>

    <div class="sort-outer">
        <div class="sort-inner">
            <h1 class="sort-h1">Bücher sortieren</h1>
            
            <form method="GET" action="<?php echo isset($_SESSION['admin']) && $_SESSION['admin'] == 1 ? '../Admin/adminKatalog.php' : '../Katalog/katalog.php'; ?>">
                <div class="sort-buttons">
                    <button type="submit" name="sort" value="autor_asc" class="sort-button">Autor A-Z</button>
                    <button type="submit" name="sort" value="autor_desc" class="sort-button">Autor Z-A</button><br>
                    <button type="submit" name="sort" value="nummer_asc" class="sort-button">Nummer aufsteigend</button>
                    <button type="submit" name="sort" value="nummer_desc" class="sort-button">Nummer absteigend</button><br>
                    <button type="submit" name="sort" value="titel_asc" class="sort-button">Titel A-Z</button>
                    <button type="submit" name="sort" value="titel_desc" class="sort-button">Titel Z-A</button>
                </div>

                <div class="sort-back">
                    <a onclick="history.back();" class="sort-back-link">Zurück</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>