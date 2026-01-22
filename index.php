<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Sommaire des exercices PHP</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        header {
            text-align: center;
            background: rgb(185, 112, 23);
            color: white;
            padding: 15px;
        }

        .accordion {
            width: 60%;
            margin: 30px auto;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .accordion-header {
            background: rgb(185, 112, 23);
            color: white;
            padding: 12px;
            cursor: pointer;
            font-weight: bold;
        }

        .accordion-content {
            display: block;
            padding: 15px;
            background: #f9f9f9;
        }

        .accordion-content ul {
            list-style: none;
            padding: 0;
        }

        .accordion-content li {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }

        .accordion-content a {
            text-decoration: none;
            color: rgb(185, 112, 23);
        }

        .accordion-content a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<header>
    <h1>Sommaire des exercices</h1>
    <p>Cliquez pour afficher ou masquer la liste des exercices</p>
</header>

<?php
$exo = [
    1 => "Palindrome",
    2 => "Multiple de 3 et de 5",
    3 => "Tirage aléatoire",
    4 => "Calcul du PPCM",
    5 => "Calculs sur un cercle",
    6 => "Diviseurs d’un nombre",
    7 => "Test d’un nombre parfait",
    8 => "Tableau",
    9 => "Tableau associatif",
    10 => "Voyelles et Consonnes",
    11 => "Jours restants",
    12 => "Adresse client",
    13 => "Tableau d'entiers",
    14 => "Calcul TVA",
    15 => "Choix utilisateur",
    16 => "Connexion",
    17 => "Sinus"
];
?>

<div class="accordion">

    <!-- PARTIE 1 : EXERCICES -->
    <div class="accordion-header" onclick="toggleAccordion()">
        📘 Exercices PHP
    </div>

    <!-- PARTIE 2 : NOMS DES EXERCICES -->
    <div class="accordion-content" id="content">
        <ul>
            <?php foreach ($exo as $key => $value): ?>
                <li>
                    <strong>Exercice <?= $key ?> :</strong>
                    <a href="exo<?= $key ?>.php"><?= $value ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

</div>

<script>
    function toggleAccordion() {
        let content = document.getElementById("content");
        content.style.display = (content.style.display === "block") ? "none" : "block";
    }
</script>

</body>
</html>