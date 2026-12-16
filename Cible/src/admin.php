<?php
require_once "bdd.php";
session_start();

if (!isset($_COOKIE["pseudo"])) {
    header("Location: login.php");
    exit;
}

// Le rôle est vérifié à partir du cookie du navigateur.
if ($_COOKIE["role"] != "admin") {
    die("Accès réservé aux administrateurs.");
}

$utilisateurs = $bdd->query("SELECT id, pseudo, email, role_user FROM Utilisateur")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Administration</h1>
        <nav><a href="index.php">Accueil</a></nav>
    </header>

    <main class="container">
        <h2>Liste des utilisateurs</h2>
        <table>
            <tr><th>ID</th><th>Pseudo</th><th>Email</th><th>Rôle</th></tr>
            <?php foreach ($utilisateurs as $utilisateur) { ?>
                <tr>
                    <td><?php echo $utilisateur["id"]; ?></td>
                    <td><?php echo $utilisateur["pseudo"]; ?></td>
                    <td><?php echo $utilisateur["email"]; ?></td>
                    <td><?php echo $utilisateur["role_user"]; ?></td>
                </tr>
            <?php } ?>
        </table>
    </main>
</body>
</html>
