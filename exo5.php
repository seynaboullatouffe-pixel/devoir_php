<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercice 5 </title>
</head>
<body>

<h3 style="text-align: center; background: rgb(185, 112, 23); padding: 20px">Exercice5: Calculs sur un cercle</h3>

<form method="post">
    <input type="number" name="rayon" step="any" required placeholder="Entrez le rayon">
    <input type="submit" value="Calculer">
</form>

<?php
if (isset($_POST['rayon'])) {

    $rayon = $_POST['rayon'];

    $diametre = 2 * $rayon;
    $perimetre = 2 * pi() * $rayon;
    $surface = pi() * $rayon * $rayon;

    echo "Diamètre : $diametre <br>";
    echo "Périmètre : $perimetre <br>";
    echo "Surface : $surface";
}
?>
<br>
<br>
<a href="index.php">
    <button type="button">Accueil</button>
</a>
</body>
</html>
