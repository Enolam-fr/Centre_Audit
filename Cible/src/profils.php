<?php
require_once "bdd.php";
session_start();

if (!isset($_COOKIE["pseudo"])) {
    header("Location: login.php");
    exit;
}

$id = isset($_GET["id"]) ? $_GET["id"] : "";

if (isset($_POST["modifier"])) {
    $email = $_POST["email"];
    $bio = $_POST["bio"];

    $sql = "UPDATE Utilisateur SET email = '$email', bio = '$bio' WHERE id = '$id'";
    $bdd->query($sql);

    header("Location: profils.php?id=" . $id);
    exit;
}

if ($id != "") {
    $profil = $bdd->query("SELECT * FROM Utilisateur WHERE id = '$id'")->fetch(PDO::FETCH_ASSOC);
} else {
    $profil = false;
}

$utilisateurs = $bdd->query("SELECT id, pseudo FROM Utilisateur")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Profils</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Annuaire des agents</h1>
        <nav><a href="index.php">Accueil</a></nav>
    </header>

    <main class="container">
        <h2>Choisir un profil</h2>
        <ul>
            <?php foreach ($utilisateurs as $utilisateur) { ?>
                <li>
                    <a href="profils.php?id=<?php echo $utilisateur["id"]; ?>">
                        <?php echo $utilisateur["pseudo"]; ?>
                    </a>
                </li>
            <?php } ?>
        </ul>

        <?php if ($profil) { ?>
            <section class="panel">
                <h2>Profil de <?php echo $profil["pseudo"]; ?></h2>
                <p>Email : <?php echo $profil["email"]; ?></p>
                <p>Biographie : <?php echo $profil["bio"]; ?></p>

                <h3>Modifier les informations</h3>
                <form method="POST">
                    <label>Nouvel email</label>
                    <input type="email" name="email" value="<?php echo $profil["email"]; ?>">

                    <label>Biographie</label>
                    <textarea name="bio"><?php echo $profil["bio"]; ?></textarea>

                    <button type="submit" name="modifier">Enregistrer</button>
                </form>
            </section>
        <?php } ?>
    </main>
</body>
</html>
