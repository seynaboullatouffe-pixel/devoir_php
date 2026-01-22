<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercice 16 </title>
</head>
<body>

<h3 style="text-align: center; background: rgb(185, 112, 23); padding: 20px">Exercice 16 : Connexion</h3>

<form method="post">
    <input type="text" name="login" placeholder="Identifiant" required><br><br>
    <input type="password" name="motdepasse" placeholder="Mot de passe" required><br><br>
    <input type="submit" value="Se connecter">
</form>

<?php
if (isset($_POST['login']) && isset($_POST['motdepasse'])) {

    // Identifiants corrects (exemple)
    $loginCorrect = "admin";
    $mdpCorrect = "1234";

    $login = $_POST['login'];
    $mdp = $_POST['motdepasse'];

    if ($login == $loginCorrect && $mdp == $mdpCorrect) {
        echo "<p><strong>Connexion réussie</strong></p>";
    } else {
        echo "<p><strong>Identifiant ou mot de passe incorrect</strong></p>";
    }
}
?>

<br>
<br>
<a href="index.php">
    <button type="button">Accueil</button>
</a>
</body>
</html>