<?php
/* =====================================================================
   TP 6 - Exercice 1 : Etudiants-Note
   Fichier : www/exo1/index.php
   URL     : localhost:80/exo1/index.php  (slide 55)
   ===================================================================== */

// Les instructions se terminent par un point-virgule ; (slide 59)
// Les commentaires: // ou # sur une ligne, /* */ sur plusieurs lignes (slide 59)

// Déclaration d'un tableau associatif "etudiantsNote" (slide 64)
// Clé = nom de l'étudiant, Valeur = sa moyenne
// Variables en PHP: préfixe $ et typage dynamique (slides 12 et 60)
$etudiantsNote = array(
    'JOHN'   => 9,
    'BOB'    => 15.5,
    'RAYANE' => 7,
    'ROSIE'  => 13
);

// Déclaration d'une fonction avec paramètre et retour (slide 71)
// estAdmissible(note) vérifie si la note est >= 10
function estAdmissible($note) {
    // Opérateur rationnel >= (slide 66)
    // Retourne un booléen true/false (slide 60 et 71)
    return $note >= 10;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Etudiants-Note</title>
</head>
<body>
    <!-- Code HTML mélangé avec du PHP (slides 27 et 58) -->
    <!-- Le tableau doit avoir id="table1" et border="1" -->
    <table id="table1" border="1">
        <!-- Ligne d'en-tête (sans classe "row") -->
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>
        <?php
        // Ici on utilise une boucle foreach sur un tableau associatif (slide 69)
        // $etudiant = clé (nom), $note = valeur (moyenne)
        foreach ($etudiantsNote as $etudiant => $note) {

            // Ici on utilise une condition if/else (slide 67)
            // et un appel de fonction (slide 71)
            if (estAdmissible($note)) {
                $couleur = "rgb(136,248,136)";  // vert
            } else {
                $couleur = "rgb(251,173,173)";  // rouge
            }

            // echo + concaténation avec le point (.) (slides 60 et 61)
            // Guillemets doubles: les variables sont interprétées (slide 61)
            // CSS inline (style="...") comme demandé par l'énoncé
            echo "<tr class='row'>";
            echo "    <td class='etud'>" . $etudiant . "</td>";
            echo "    <td class='note' style='background-color:" . $couleur . ";'>" . $note . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
