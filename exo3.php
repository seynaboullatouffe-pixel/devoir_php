<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tirage aléatoire</title>
</head>
<body>
<h3 style="text-align: center; background: rgb(185, 112, 23); padding: 20px">Exercice3 : Tirage aléatoire</h3>

<form method="post">
    <input type="number" name="nombre" min="100" max="999" required>
    <input type="submit" value="Lancer">
</form>

<?php
if (isset($_POST['nombre'])) {

    $nombre = $_POST['nombre'];
    $compteur = 0;

    do {
        $tirage = rand(100, 999);
        $compteur++;
    } while ($tirage != $nombre);

    echo "Nombre trouvé : $tirage <br>";
    echo "Nombre de tentatives : $compteur";
}
?>
<br>
<br>
<a href="index.php">
    <button type="button">Accueil</button>
</a>
</body>
</html>