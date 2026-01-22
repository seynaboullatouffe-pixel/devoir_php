<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercice 13</title>
</head>
<body>

<h3 style="text-align: center; background: rgb(185, 112, 23); padding: 20px">Exercice 13 : Moyenne, Minimum et Maximum</h3>

<form method="post">
    <input type="text" name="nombres" required 
           placeholder="Ex : 10 5 8 20">
    <input type="submit" value="Calculer">
</form>

<?php
if (isset($_POST['nombres'])) {

    $tableau = explode(" ", $_POST['nombres']);

    $somme = array_sum($tableau);
    $nb = count($tableau);

    $moyenne = $somme / $nb;
    $minimum = min($tableau);
    $maximum = max($tableau);

    echo "<p>Nombres : " . implode(", ", $tableau) . "</p>";
    echo "<p>Moyenne : <strong>$moyenne</strong></p>";
    echo "<p>Minimum : <strong>$minimum</strong></p>";
    echo "<p>Maximum : <strong>$maximum</strong></p>";
}
?>

<br>
<br>
<a href="index.php">
    <button type="button">Accueil</button>
</a>
</body>
</html>