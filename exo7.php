<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercice 7</title>
</head>
<body>

<h3 style="text-align: center; background: rgb(185, 112, 23); padding: 20px">Exercice 7 : Test d’un nombre parfait</h3>

<form method="post">
    <input type="number" name="nombre" required placeholder="Entrez un nombre">
    <input type="submit" value="Tester">
</form>

<?php
if (isset($_POST['nombre'])) {

    $nombre = $_POST['nombre'];
    $somme = 0;

    for ($i = 1; $i < $nombre; $i++) {
        if ($nombre % $i == 0) {
            $somme += $i;
        }
    }

    if ($somme == $nombre) {
        echo "<strong>$nombre</strong> est un nombre parfait.";
    } else {
        echo "<strong>$nombre</strong> n'est pas un nombre parfait.";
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