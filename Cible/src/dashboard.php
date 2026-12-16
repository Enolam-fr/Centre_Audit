<?php
require_once "bdd.php";
session_start();

if (!isset($_COOKIE["pseudo"])) {
    header("Location: login.php");
    exit;
}

$nombreUtilisateurs = $bdd->query("SELECT COUNT(*) FROM Utilisateur")->fetchColumn();
$nombreMessages = $bdd->query("SELECT COUNT(*) FROM Messages")->fetchColumn();
$nombreRapports = $bdd->query("SELECT COUNT(*) FROM Rapports")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Tableau de bord</h1>
        <nav><a href="index.php">Retour à l'accueil</a></nav>
    </header>

    <main class="container">
        <h2>Statistiques de CyclOps</h2>

        <section class="cards">
            <article><h3>Utilisateurs</h3><p><?php echo $nombreUtilisateurs; ?></p></article>
            <article><h3>Messages</h3><p><?php echo $nombreMessages; ?></p></article>
            <article><h3>Rapports</h3><p><?php echo $nombreRapports; ?></p></article>
        </section>

        <p><a href="admin.php">Gestion des utilisateurs</a></p>
    </main>
</body>
</html>
