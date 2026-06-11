<?php
include "../db.php";
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel = "stylesheet" href = "katalog.css">
</head>
<body>
    <div class = "hintergrund"><h1><i>Katalog</i></h1></div>

    <div class="nav">
    <nav class = "navbar">
        <a href="../home.html"><img src = "../pics/regal.png" alt = "Katalog"></a>
        <a href="../Über uns/ueberUns.html"><img src = "../pics/ueberUns.jpg" alt = "Über uns"></a>
        <a href = "../Kontakt/kontakt.html"><img src ="../pics/kontakt.jpg" alt = "Kontakt"></a>
        <a href = "../Login/login.php"><img src="../pics/login.jpg" alt = "Login"></a>
    </nav>

    <div class = "text">
        <p>Home</p>
        <p>Über uns</p>
        <p>Kontakt</p>
        <p>Login</p>
    </div>

    <div class = "formular">
        <form method = "GET" action = "katalog.php">
        <div class = "searchbar-block">
            <input type = "text" name = "suchen" placeholder = "Nach Büchern suchen" class = "searchbar">
            <button type="submit" class = "search">
                <img src="../pics/search.png" alt="Suchen" class = "search">
            </button>
            <button type="button" class = "filter" onclick="window.location.href='../Filter/filter.php';">
                <img src="../pics/filter.png" alt="Filter" class = "filter">
            </button>
            <button type="button" class = "sort" onclick="window.location.href='../Sortieren/sortieren.php';">
            <img src="../pics/sortieren.png" alt="Sortieren" class = "sort">
            </button>
        </div>
        </form>
    </div>

    <?php

        $per_page = 12; // Anzahl der Bücher pro Seite
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;

        // Prüfe ob Filter oder Suche aktiv ist
        $has_filter = isset($_GET['titel']) || isset($_GET['autor']) || isset($_GET['jahrgang']) || isset($_GET['katalognummer']) || isset($_GET['zustand']) || isset($_GET['suchen']);

        // Baue WHERE Klausel basierend auf Filterkriterien
        $where_parts = array();
        $params = array();
        
        // Suche im Titel
        if(isset($_GET['suchen']) && !empty($_GET['suchen'])){
            $where_parts[] = "(Title LIKE :suchen OR autor LIKE :suchen)";
            $params[':suchen'] = "%" . $_GET['suchen'] . "%";
        }
        
        // Filter nach Titel
        if(isset($_GET['titel']) && !empty($_GET['titel'])){
            $where_parts[] = "Title LIKE :titel";
            $params[':titel'] = "%" . $_GET['titel'] . "%";
        }
        
        // Filter nach Autor
        if(isset($_GET['autor']) && !empty($_GET['autor'])){
            $where_parts[] = "autor LIKE :autor";
            $params[':autor'] = "%" . $_GET['autor'] . "%";
        }
            
            // Filter nach Jahrgang
            if(isset($_GET['jahrgang']) && !empty($_GET['jahrgang'])){
                $where_parts[] = "Jahr LIKE :jahrgang";
                $params[':jahrgang'] = "%" . $_GET['jahrgang'] . "%";
            }
            
            // Filter nach Katalognummer
            if(isset($_GET['katalognummer']) && !empty($_GET['katalognummer'])){
                $where_parts[] = "katalog LIKE :katalognummer";
                $params[':katalognummer'] = "%" . $_GET['katalognummer'] . "%";
            }
            
            // Filter nach Zustand
            if(isset($_GET['zustand']) && !empty($_GET['zustand'])){
                $where_parts[] = "zustand = :zustand";
                $params[':zustand'] = $_GET['zustand'];
            }
            
            $where_clause = !empty($where_parts) ? "WHERE " . implode(" AND ", $where_parts) : "";
            
            // Sortierung
            $order_clause = '';
            if (isset($_GET['sort'])) {
                switch ($_GET['sort']) {
                    case 'autor_asc':
                        $order_clause = 'ORDER BY autor ASC';
                        break;
                    case 'autor_desc':
                        $order_clause = 'ORDER BY autor DESC';
                        break;
                    case 'nummer_asc':
                        $order_clause = 'ORDER BY nummer ASC';
                        break;
                    case 'nummer_desc':
                        $order_clause = 'ORDER BY nummer DESC';
                        break;
                    case 'titel_asc':
                        $order_clause = 'ORDER BY Title ASC';
                        $where_parts[] = "Title LIKE 'A%'";
                        break;
                    case 'titel_desc':
                        $order_clause = 'ORDER BY Title DESC';
                        break;
                }
            }
            
            // Zuerst die Gesamtanzahl der Ergebnisse holen
            $sql_count = "SELECT COUNT(*) FROM buecher $where_clause";
            $stmt_count = $pdo->prepare($sql_count);
            foreach($params as $key => $value){
                $stmt_count->bindValue($key, $value);
            }
            $stmt_count->execute();
            $total_results = $stmt_count->fetchColumn();
            $total_pages = ceil($total_results / $per_page);

            if ($page > $total_pages && $total_pages > 0) $page = $total_pages;

            $offset = ($page - 1) * $per_page;

            // Dann die Ergebnisse mit LIMIT und OFFSET holen
            $sql = "SELECT * FROM buecher $where_clause $order_clause LIMIT :limit OFFSET :offset";
            $stmt = $pdo->prepare($sql);
            foreach($params as $key => $value){
                $stmt->bindValue($key, $value);
            }
            $stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();

            $ergebnisse = $stmt->fetchAll();

            echo "<div class = 'backend'>";

            foreach($ergebnisse as $buch){
                echo "<div class = 'backend2'>";
                echo "<div class = 'cover'><div class = 'cover'>Buchcover</div></div>";
                echo "<div  class = 'coverflex'>";
                echo "<b>Nummer:</b>" .  $buch['nummer'] . "<br>";
                echo "<b>Katalog:</b>" .  $buch['katalog'] . "<br>";
                echo "<b>Titel:</b> " . $buch['Title'] . "<br>";
                echo "<b>Kategorie:</b>" .  $buch['kategorie'] . "<br>";
                echo "<b>Verkauft:</b>" .  $buch['verkauft'] . "<br>";
                echo "<b>Käufer:</b>" .  $buch['kaufer'] . "<br>";
                echo "<b>Autor:</b> " . $buch['autor'] . "<br>";
                echo "<a href='../Buch_Details/buch_details.php?id=" . $buch['id'] . "'class = 'link_buch_details'>Mehr anzeigen</a>";
                echo "</div>";
                echo "</div>";
            }

            echo "</div>";

            // Pagination Links - mit Filter-Parametern
            if ($total_pages > 1) {
                echo "<div class = 'pagination'>";
                echo "<div class = 'pagination'>Seite <strong>$page</strong> von <strong>$total_pages</strong></div>";
                
                // Baue Query-String mit allen Parametern
                $query_params = array();
                foreach($_GET as $key => $value){
                    if($key !== 'page'){
                        $query_params[] = urlencode($key) . "=" . urlencode($value);
                    }
                }
                $query_string = !empty($query_params) ? "&" . implode("&", $query_params) : "";
                
                // Zurück
                if ($page > 1) {
                    echo "<a href='?page=" . ($page - 1) . $query_string . "'class = 'back-btn'>Zurück</a>";
                }
                
                // Erste Seite
                echo "<a href='?page=1" . $query_string . "'class = 'first-page'>1</a>";
                
                // Letzte Seite
                if ($total_pages > 1) {
                    echo "<a href='?page=" . $total_pages . $query_string . "'class = 'last-page'>" . $total_pages . "</a>";
                }
                
                // Weiter
                if ($page < $total_pages) {
                    echo "<a href='?page=" . ($page + 1) . $query_string . "'class = 'next-btn'>Weiter</a>";
                }
                
                echo "</div>";
            }

    ?>
    </div>
</body>
</html>