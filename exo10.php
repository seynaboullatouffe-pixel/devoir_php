<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercice 10</title>
</head>
<body>

<h3 style="text-align: center; background: rgb(185, 112, 23); padding: 20px">Exercice 10 : Comptage des voyelles et consonnes</h3>

<form method="post">
    <input type="text" name="chaine" required placeholder="Entrez une phrase">
    <input type="submit" value="Compter">
</form>

<?php
if (isset($_POST['chaine'])) {

    $chaine = strtolower($_POST['chaine']);
    $voyelles = ['a', 'e', 'i', 'o', 'u', 'y'];
    $nbVoyelles = 0;
    $nbConsonnes = 0;

    for ($i = 0; $i < strlen($chaine); $i++) {
        $caractere = $chaine[$i];

        if (ctype_alpha($caractere)) {
            if (in_array($caractere, $voyelles)) {
                $nbVoyelles++;
            } else {
                $nbConsonnes++;
            }
        }
    }

    echo "Nombre de voyelles : <strong>$nbVoyelles</strong><br>";
    echo "Nombre de consonnes : <strong>$nbConsonnes</strong>";
}
?>

<br>
<br>
<a href="index.php">
    <button type="button">Accueil</button>
</a>
</body>
</html>