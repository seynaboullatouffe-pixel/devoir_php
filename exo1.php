<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Palindrome</title>
</head>
<body>
    <h3 style="text-align: center; background: rgb(185, 112, 23); padding: 20px">Exercice1</h3>
<form method="post">
    <label>Entrez un mot :</label>
    <input type="text" name="mot">
    <input type="submit" value="Vérifier">
</form>

<?php
if (isset($_POST['mot'])) {
    $mot = $_POST['mot'];
    $motInverse = strrev($mot);

    if ($mot == $motInverse) {
        echo "<p>Le mot <b>$mot<b/> est un palindrome.<p/>";
        } else {
            echo "<p>Le mot <b>$mot<b/> n'est pas un palindrome.<p/>";
        }
}
?>
<br>
<a href="index.php">
    <button type="button">Accueil</button>
</a>

</body>
</html>