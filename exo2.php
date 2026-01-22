<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiple de 3 et de 5</title>
</head>
<body>
    <h3 style="text-align: center; background: rgb(185, 112, 23); padding: 20px">Exercice2 : Multiple de 3 et de 5</h3>
<form method="post">
    <label>Entrez un nombre :</label>
    <input type="number" name="nombre">
    <input type="submit" value="tester">
</form>

<?php
if (isset($_POST['nombre'])) {
    $nombre = $_POST['nombre'];

    if ($nombre % 3 == 0 && $nombre % 5 == 0) {
        echo "<p>Le nombre est un multiple de 3 et de 5.</p>";
    } else {  
        echo "<p>Le nombre n'est pas un multiple de 3 et de 5.</p>";  
    }
}

?>
<br>
<a href="index.php">
    <button type="button">Accueil</button>
</a>
</body>
</html>