<?php
require_once "bdd.php";
session_start();

if (!isset($_COOKIE["pseudo"])) {
    header("Location: login.php");
    exit;
}

$pseudo = $_COOKIE["pseudo"];
$message = "";

if (isset($_POST["enregistrer"])) {
    $email = $_POST["email"];

    $sql = "UPDATE Utilisateur SET email = '$email' WHERE pseudo = '$pseudo'";
    $bdd->query($sql);

    $message = "Vos paramètres ont été enregistrés.";
}

$utilisateur = $bdd->query(
    "SELECT * FROM Utilisateur WHERE pseudo = '$pseudo'"
)->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paramètres</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Paramètres du compte</h1>
        <nav><a href="index.php">Accueil</a></nav>
    </header>

    <main class="container">
        <h2>Mes informations</h2>

        <?php if ($message != "") { ?>
            <p class="message"><?php echo $message; ?></p>
        <?php } ?>

        <form method="POST">
            <label>Adresse email</label>
            <input type="email" name="email"
                   value="<?php echo $utilisateur["email"]; ?>">
            <button type="submit" name="enregistrer">Enregistrer</button>
        </form>
    </main>
</body>
</html>
