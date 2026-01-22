<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercice 4</title>
</head>
<body>

<h3 style="text-align: center; background: rgb(185, 112, 23); padding: 20px">Exercice 4: Calcul du PPCM</h3>

<form method="post">
    <input type="number" name="a" required placeholder="Nombre 1">
    <input type="number" name="b" required placeholder="Nombre 2">
    <input type="submit" value="Calculer">
</form>

<?php
if (isset($_POST['a']) && isset($_POST['b'])) {

    $a = $_POST['a'];
    $b = $_POST['b'];

    $ppcm = max($a, $b);

    while ($ppcm % $a != 0 || $ppcm % $b != 0) {
        $ppcm++;
    }

    echo "Le PPCM de $a et $b est : <strong>$ppcm</strong>";
}
?>
<br>
<br>
<a href="index.php">
    <button type="button">Accueil</button>
</a>

</body>
</html>