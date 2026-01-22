<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercice 8</title>
</head>
<body>

<h3 style="text-align: center; background: rgb(185, 112, 23); padding: 20px">Exercice 8 : Moyenne, Minimum et Maximum</h3>

<form method="post">
    <input type="text" name="nombres" required 
           placeholder="Ex : 10 5 8 20">
    <input type="submit" value="Calculer">
</form>

<?php
if (isset($_POST['nombres'])) {

    // Transformation de la saisie en tableau
    $tableau = explode(" ", $_POST['nombres']);

    $somme = array_sum($tableau);
    $nombreElements = count($tableau);

    $moyenne = $somme / $nombreElements;
    $minimum = min($tableau);
    $maximum = max($tableau);

    echo "Nombres saisis : " . implode(", ", $tableau) . "<br>";
    echo "Moyenne : $moyenne <br>";
    echo "Minimum : $minimum <br>";
    echo "Maximum : $maximum";
}
?>

<br>
<br>
<a href="index.php">
    <button type="button">Accueil</button>
</a>
</body>
</html>