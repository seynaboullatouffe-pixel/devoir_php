<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercice 14 </title>
</head>
<body>

<h3 style="text-align: center; background: rgb(185, 112, 23); padding: 20px">Exercice 14 : Calcul TVA</h3>

<?php
$prixHT = $_POST['prix_ht'] ?? '';
$tauxTVA = $_POST['taux_tva'] ?? '';
$montantTVA = '';
$prixTTC = '';

if (isset($_POST['calculer'])) {
    $montantTVA = $prixHT * $tauxTVA / 100;
    $prixTTC = $prixHT + $montantTVA;
}
?>

<form method="post">
    Prix HT :<br>
    <input type="number" step="any" name="prix_ht" value="<?= $prixHT ?>" required><br><br>

    Taux TVA (%) :<br>
    <input type="number" step="any" name="taux_tva" value="<?= $tauxTVA ?>" required><br><br>

    Montant TVA :<br>
    <input type="text" value="<?= $montantTVA ?>" readonly><br><br>

    Prix TTC :<br>
    <input type="text" value="<?= $prixTTC ?>" readonly><br><br>

    <input type="submit" name="calculer" value="Calculer">
</form>

<br>
<br>
<a href="index.php">
    <button type="button">Accueil</button>
</a>
</body>
</html>


