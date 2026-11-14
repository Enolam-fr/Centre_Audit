<?php
session_start();
if(isset($_COOKIE["pseudo"])){
    echo "<h1> Bonjour " . $_COOKIE['pseudo'] . " !!!</h1>";
} else {
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil CyclOps Target</title>
</head>
<body>
    <a href="login.php" onclick="<?=setcookie("hello", "", time()-3600);?>">Déconnexion</a>
    <hr>
    <p>Bienvenue dans l'oeil du cyclone.</p>
    <?php
    if($_COOKIE["role"] == "admin"){
        ?>
        <a href="dashboard.php">DASHBOARD</a>
        <?php
    }
    ?>
    

</body>
</html>
