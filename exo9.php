<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercice 9 </title>
</head>
<body>

<h3 style="text-align: center; background: rgb(185, 112, 23); padding: 20px">Exercice 9 : Tableau multidimensionnel associatif</h3>

<?php
$personnes = [
    "Latouffe" => [
        "prenom" => "Narr bou rafét",
        "ville"  => "Mbour",
        "age"    => 22
    ],
    "Séne" => [
        "prenom" => "Diarra",
        "ville"  => "Dakar",
        "age"    => 20
    ],
    "Diallo" => [
        "prenom" => "Karfala",
        "ville"  => "Ziguinchor",
        "age"    => 20
    ]
];

// Affichage
foreach ($personnes as $nom => $infos) {
    echo "<strong>Nom :</strong> $nom <br>";
    echo "Prénom : " . $infos["prenom"] . "<br>";
    echo "Ville : " . $infos["ville"] . "<br>";
    echo "Âge : " . $infos["age"] . " ans<br><br>";
}
?>

<br>
<br>
<a href="index.php">
    <button type="button">Accueil</button>
</a>
</body>
</html>