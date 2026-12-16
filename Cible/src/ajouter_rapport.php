
<?php
require_once "bdd.php";
session_start();

if (!isset($_COOKIE["pseudo"])) {
    header("Location: login.php");
    exit;
}

$message = "";

if (isset($_POST["publier"])) {
    $titre = $_POST["titre"];
    $description = $_POST["description"];

    $sql = "INSERT INTO Rapports (titre, description)
            VALUES (?, ?)";

    $requete = $bdd->prepare($sql);
    $requete->execute([$titre, $description]);

    $message = "Votre rapport a été publié !";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un rapport</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Ajouter un rapport</h1>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="recherche.php">Retour aux rapports</a>
        </nav>
    </header>

    <main class="container">

        <h2>Nouveau rapport</h2>

        <?php if ($message != "") { ?>
            <p><?php echo $message; ?></p>
        <?php } ?>

        <form method="POST">

            <label>Titre du rapport</label>
            <input type="text" name="titre" required>

            <label>Description</label>
            <textarea name="description" required></textarea>

            <button type="submit" name="publier">
                Publier le rapport
            </button>

        </form>

    </main>

</body>
</html>
