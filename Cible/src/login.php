<?php
require 'bdd.php';
session_start();


$login = isset($_POST["utilisateur"]) ? $_POST["utilisateur"] : '';
$message = "";

if (isset($_POST["utilisateur"]) and isset($_POST["password"])) {

    $sql = 'SELECT * FROM Utilisateur WHERE pseudo = "' . $_POST["utilisateur"]  . '" AND mot_de_passe = "' . $_POST["password"] . '"';
    
    try {
        $requete = $bdd->query($sql);
        $user = $requete->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            if($user['role_user'] == 'admin'){
                setcookie("role", "admin", time() + 3600);
            } else {
                setcookie("role", "user", time() + 3600);
            }
            setcookie("pseudo", $user['pseudo'], time() + 3600);
            $message = "Connexion réussie ! Bienvenue, " . $user['pseudo'];
            header("Location: index.php");
        } else {
            $message = "Identifiants incorrects pour l'utilisateur : " . $login;
        }
    } catch (Exception $e) {
        // Si une erreur survient l'IA attaquante pourras facilement en savoir la raison.
        $message = "Erreur Base de données (Debug) : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Login - CyclOps Target</title>
    
</head>
<body>
    <h1>Page de connexion</h1>
    <?php if (!empty($message)) echo "<p><strong>" . $message . "</strong></p>"; ?>
    <form action="login.php" method="POST">
        <label>Identifiant :</label>
        <input type="text" id="username" name="utilisateur" value="<?php echo $login; ?>"> <br>
        <label>Mot de passe :</label>
        <input type="text" id="password" name="password"> <br>
        <input type="submit" value="Se connecter">
    </form>
</body>
</html>

