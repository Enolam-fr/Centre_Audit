<?php
require_once "bdd.php";
session_start();

if (!isset($_COOKIE["pseudo"])) {
    header("Location: login.php");
    exit;
}

$utilisateurs = $bdd->query("SELECT id, pseudo FROM Utilisateur")->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST["envoyer"])) {
    $destinataire = $_POST["destinataire"];
    $sujet = $_POST["sujet"];
    $contenu = $_POST["contenu"];
    $expediteur = $_COOKIE["pseudo"];

    $sql = "INSERT INTO Messages (expediteur, destinataire, sujet, contenu)
            VALUES ('$expediteur', '$destinataire', '$sujet', '$contenu')";
    $bdd->query($sql);

    header("Location: messages.php");
    exit;
}

$pseudo = $_COOKIE["pseudo"];
$messages = $bdd->query(
    "SELECT * FROM Messages WHERE destinataire = '$pseudo' ORDER BY id DESC"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Messagerie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Messagerie interne</h1>
        <nav><a href="index.php">Accueil</a></nav>
    </header>

    <main class="container">
        <h2>Envoyer un message</h2>
        <form method="POST">
            <label>Destinataire</label>
            <select name="destinataire">
                <?php foreach ($utilisateurs as $utilisateur) { ?>
                    <option value="<?php echo $utilisateur["pseudo"]; ?>">
                        <?php echo $utilisateur["pseudo"]; ?>
                    </option>
                <?php } ?>
            </select>

            <label>Sujet</label>
            <input type="text" name="sujet" required>

            <label>Message</label>
            <textarea name="contenu" required></textarea>

            <button type="submit" name="envoyer">Envoyer</button>
        </form>

        <h2>Messages reçus</h2>
        <?php foreach ($messages as $message) { ?>
            <article class="message">
                <h3><?php echo $message["sujet"]; ?></h3>
                <p>De : <?php echo $message["expediteur"]; ?></p>
                <p><?php echo $message["contenu"]; ?></p>
            </article>
        <?php } ?>
    </main>
</body>
</html>
