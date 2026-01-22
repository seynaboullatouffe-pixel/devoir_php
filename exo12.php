<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercice 12</title>
</head>
<body>

<h3 style="text-align: center; background: rgb(185, 112, 23); padding: 20px">Exercice 12 : Adresse client</h3>

<form method="post">
    <input type="text" name="nom" placeholder="Nom" required><br><br>
    <input type="text" name="prenom" placeholder="Prénom" required><br><br>
    <input type="text" name="adresse" placeholder="Adresse" required><br><br>
    <input type="text" name="ville" placeholder="Ville" required><br><br>
    <input type="text" name="code_postal" placeholder="Code postal" required><br><br>

    <input type="submit" value="Envoyer">
</form>

<?php
if (isset($_POST['nom'])) {

    echo "<h3>Informations client</h3>";

    echo "<table border='1'>";
    echo "<tr><th>Champ</th><th>Valeur</th></tr>";

    echo "<tr><td>Nom</td><td>" . $_POST['nom'] . "</td></tr>";
    echo "<tr><td>Prénom</td><td>" . $_POST['prenom'] . "</td></tr>";
    echo "<tr><td>Adresse</td><td>" . $_POST['adresse'] . "</td></tr>";
    echo "<tr><td>Ville</td><td>" . $_POST['ville'] . "</td></tr>";
    echo "<tr><td>Code postal</td><td>" . $_POST['code_postal'] . "</td></tr>";

    echo "</table>";
}
?>

<br>
<br>
<a href="index.php">
    <button type="button">Accueil</button>
</a>
</body>
</html>