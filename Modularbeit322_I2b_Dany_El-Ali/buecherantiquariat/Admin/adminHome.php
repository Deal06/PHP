<?php
session_start();

if (!isset($_SESSION["admin"]) || $_SESSION["admin"] != 1) {

    header("Location: ../home.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel = "stylesheet" href  = "../home.css">
</head>
<body>
    <div class="hintergrund">
        <h1><i>Second Chapter (Admin)</i></h1>
    </div>
    
    <div class="nav">
    <nav class = "navbar">
        <a href="adminKatalog.php"><img src = "../pics/regal.png" alt = "Katalog"></a>
        <a href="../Über uns/ueberUns.html"><img src = "../pics/ueberUns.jpg" alt = "Über uns"></a>
        <a href = "kunden.php"><img src ="../pics/kontakt.jpg" alt = "Kontakt"></a>
        <a href = "../Login/login.php"><img src="../pics/login.jpg" alt = "Login"></a>
    </nav>
    <div class = "text">
        <p>Katalog</p>
        <p>Über uns</p>
        <p>Kunden</p>
        <p>Login</p>
    </div>
    <div class = "box">
        <p>Treten Sie ein in eine Welt voller Geschichten, die die Zeit überdauert haben.  
        Unser Antiquariat bietet eine sorgfältig kuratierte Sammlung von Büchern, die in jeder Ausgabe ihre eigene Geschichte erzählen.  
        Von historischen Klassikern über vergessene Schätze bis zu literarischen Raritäten – hier finden Sammler, Liebhaber und neugierige Leser gleichermaßen etwas Besonderes.  

        Lassen Sie sich von den Seiten verzaubern, spüren Sie den Duft alter Bücher und entdecken Sie handgeschriebene Notizen vergangener Leser.  
        Jeder Titel in unserem Sortiment ist ein kleines Fenster in die Vergangenheit, ein Zeugnis menschlicher Gedanken, Kreativität und Inspiration.  

        Ob Sie auf der Suche nach einem Geschenk, einem seltenen Fund oder einfach nach dem nächsten Buch für gemütliche Stunden sind – in unserem Antiquariat wartet ein Schatz darauf, von Ihnen entdeckt zu werden.
    </p>
    </div>
    </div>
</body>
</html>