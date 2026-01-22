<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercice 11</title>
</head>
<body>

<h3 style="text-align: center; background: rgb(185, 112, 23); padding: 20px">Exercice 11 : Nombre de jours restants jusqu'à la fin de l'année</h3>

<form method="post">
    <input type="date" name="date" required>
    <input type="submit" value="Calculer">
</form>

<?php
if (isset($_POST['date'])) {

    $dateSaisie = $_POST['date'];
    $annee = date("Y", strtotime($dateSaisie));

    $dateFin = $annee . "-12-31";

    $timestamp1 = strtotime($dateSaisie);
    $timestamp2 = strtotime($dateFin);

    $joursRestants = ($timestamp2 - $timestamp1) / (60 * 60 * 24);

    echo "Il reste <strong>$joursRestants</strong> jour(s) jusqu'à la fin de l'année.";
}
?>

<br>
<br>
<a href="index.php">
    <button type="button">Accueil</button>
</a>
</body>
</html>