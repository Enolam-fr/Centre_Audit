<?php
session_start();

if (!isset($_COOKIE["pseudo"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - CyclOps Target</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>CyclOps Target</h1>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="messages.php">Messages</a>
            <a href="profils.php">Profils</a>
            <a href="recherche.php">Recherche</a>
            <a href="parametres.php">Paramètres</a>
            <a href="login.php?logout=1">Déconnexion</a>
        </nav>
    </header>
    <main class="container">
        <h2>Bienvenue <?php echo $_COOKIE["pseudo"]; ?> !</h2>
        <p>Bienvenue dans l'oeil du cyclone.</p>
        <?php
        if ($_COOKIE["role"] == "admin") {
            echo '<p><a href="admin.php">Accéder à l’administration</a></p>';
        }
        ?>
        <section class="cards">
            <article>
                <h3>Messagerie</h3>
                <p>Consultez les messages reçus et envoyez-en aux autres agents.</p>
                <a href="messages.php">Ouvrir</a>
            </article>
            <article>
                <h3>Annuaire</h3>
                <p>Consultez les profils des membres de CyclOps.</p>
                <a href="profils.php">Ouvrir</a>
            </article>
            <article>
                <h3>Rapports</h3>
                <p>Recherchez des rapports dans la base de données.</p>
                <a href="recherche.php">Ouvrir</a>
            </article>
        </section>
    </main>
</body>
</html>
