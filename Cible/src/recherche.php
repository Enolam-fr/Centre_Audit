<?php
require_once "bdd.php";
session_start();

if (!isset($_COOKIE["pseudo"])) {
    header("Location: login.php");
    exit;
}

$resultats = [];
$recherche = "";

if (isset($_GET["recherche"])) {
    $recherche = $_GET["recherche"];

    // La recherche est ajoutée directement dans la requête SQL.
    $sql = "SELECT * FROM Rapports WHERE titre LIKE '%$recherche%'";
    $resultats = $bdd->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche de rapports</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Recherche de rapports</h1>
        <nav><a href="index.php">Accueil</a></nav>
    </header>

    <main class="container">
        <form method="GET">
            <label>Nom du rapport</label>
            <input type="text" name="recherche" value="<?php echo $recherche; ?>">
            <button type="submit">Rechercher</button>
        </form>
        <p>
            <a href="ajouter_rapport.php">
                + Ajouter un rapport
            </a>
        </p>
        <?php foreach ($resultats as $rapport) { ?>
            <article class="panel">
                <h2><?php echo $rapport["titre"]; ?></h2>
                <p><?php echo $rapport["description"]; ?></p>
            </article>
        <?php } ?>
    </main>
</body>
</html>
