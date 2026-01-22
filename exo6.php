<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercice 6 </title>
</head>
<body>

<h3 style="text-align: center; background: rgb(185, 112, 23); padding: 20px">Exercice6 : Diviseurs d’un nombre</h3>

<form method="post">
    <input type="number" name="nombre" required placeholder="Entrez un nombre">
    <input type="submit" value="Afficher">
</form>

<?php
if (isset($_POST['nombre'])) {

    $nombre = $_POST['nombre'];

    echo "Les diviseurs de <strong>$nombre</strong> sont : <br>";

    for ($i = 1; $i <= $nombre; $i++) {
        if ($nombre % $i == 0) {
            echo $i . " ";
        }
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