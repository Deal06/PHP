<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] != 1) {
    header('Location: ../home.php');
    exit;
}

include "../db.php";

// Suchparameter
$search = isset($_GET['suchen']) ? $_GET['suchen'] : '';

$query = "SELECT id, benutzername, name, vorname, email FROM benutzer WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (benutzername LIKE ? OR name LIKE ? OR vorname LIKE ? OR email LIKE ?)";
    $params = array_fill(0, 4, "%$search%");
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$kunden = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kundenverwaltung - Admin</title>
    <link rel="stylesheet" href="../Katalog/katalog.css">
    <link rel="stylesheet" href="kunden.css">
</head>
<body>

<div class="hintergrund">
    <h1><i>Kundenverwaltung</i></h1>
</div>

<div class="nav">

    <nav class="navbar">
        <a href="adminHome.php"><img src="../pics/regal.png" alt="Home"></a>
        <a href="../Über uns/ueberUns.html"><img src="../pics/ueberUns.jpg" alt="Über uns"></a>
        <a href="adminKatalog.php"><img src="../pics/kontakt.jpg" alt="Kontakt"></a>
        <a href="../Login/login.php"><img src="../pics/login.jpg" alt="Login"></a>
    </nav>

    <div class="text">
        <p>Home</p>
        <p>Über uns</p>
        <p>Katalog</p>
        <p>Login</p>
    </div>

    <div class="formular">
        <form method="GET" action="kunden.php">
            <div class="searchbar-block">
                <input type="text" name="suchen"
                       placeholder="Nach Kunden suchen"
                       class="searchbar"
                       value="<?php echo htmlspecialchars($search); ?>">

                <button type="submit" class="search">
                    <img src="../pics/search.png" alt="Suchen">
                </button>
            </div>
        </form>

        <div class="add-customer">
            <a href="addKunde.php" class="add-btn">Neuer Kunde</a>
        </div>
    </div>

    <div class="kunden-liste">
        <table class="kunden-table">
            <thead>
                <tr>
                    <th>Benutzername</th>
                    <th>Name</th>
                    <th>Vorname</th>
                    <th>E-Mail</th>
                    <th>Aktionen</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kunden as $kunde): ?>
                <tr>
                    <td><?= htmlspecialchars($kunde['benutzername']) ?></td>
                    <td><?= htmlspecialchars($kunde['name']) ?></td>
                    <td><?= htmlspecialchars($kunde['vorname']) ?></td>
                    <td><?= htmlspecialchars($kunde['email']) ?></td>
                    <td>
                        <a href="editKunde.php?id=<?= $kunde['id'] ?>" class="action-btn edit">Bearbeiten</a>
                        <a href="deleteKunde.php?id=<?= $kunde['id'] ?>"
                           class="action-btn delete"
                           onclick="return confirm('Bist du sicher?');">
                           Löschen
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>