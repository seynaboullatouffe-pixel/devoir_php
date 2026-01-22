<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercice 17</title>
</head>
<body>

<h3 style="text-align: center; background: rgb(185, 112, 23); padding: 20px">Exercice 17 : Calcul du sinus</h3>

<?php
function sinusAngle($angle, $unite = 'r') {

    if ($unite == 'd') {
        // degrés → radians
        $angle = deg2rad($angle);
    } elseif ($unite == 'g') {
        // grades → radians
        $angle = $angle * pi() / 200;
    }
    // radians → pas de conversion

    return sin($angle);
}
?>

<form method="post">
    Angle :<br>
    <input type="number" step="any" name="angle" required><br><br>

    Unité :<br>
    <select name="unite">
        <option value="r">Radian</option>
        <option value="d">Degré</option>
        <option value="g">Grade</option>
    </select><br><br>

    <input type="submit" value="Calculer">
</form>

<?php
if (isset($_POST['angle'])) {

    $angle = $_POST['angle'];
    $unite = $_POST['unite'];

    $resultat = sinusAngle($angle, $unite);

    echo "<p>Sinus = <strong>$resultat</strong></p>";
}
?>

<br>
<br>
<a href="index.php">
    <button type="button">Accueil</button>
</a>
</body>
</html>