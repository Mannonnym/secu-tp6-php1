<?php
/* =====================================================================
   TP 6 - Exercice 2 : Monitoring de serveurs
   Fichier : www/exo2/index.php
   URL     : localhost:80/exo2/index.php  (slide 55)
   ===================================================================== */


// Tableau associatif "serveurs" contenant 6 serveurs (slide 64)
// Clé = nom du serveur, Valeur = tableau (cpu %, ram %, status "1"/"0")
// Tableau dans un tableau (valeurs de types complexes, slide 63-64)
$serveurs = array(
    'api-01'   => array('cpu' => 45, 'ram' => 60, 'status' => "1"),
    'api-02'   => array('cpu' => 92, 'ram' => 78, 'status' => "1"),
    'db-prod'  => array('cpu' => 70, 'ram' => 95, 'status' => "1"),
    'web-01'   => array('cpu' => 30, 'ram' => 40, 'status' => "1"),
    'web-02'   => array('cpu' => 55, 'ram' => 65, 'status' => "0"),
    'cache-01' => array('cpu' => 88, 'ram' => 92, 'status' => "1")
);

// Fonction avec paramètres et retour (slide 71)
// score = 100 - (cpu + ram) / 2   (opérateurs arithmétiques, slide 66)
function calculerScore($cpu, $ram) {
    return 100 - ($cpu + $ram) / 2;
}

// Fonction: un serveur est critique si cpu > 85 OU ram > 90
// Opérateurs rationnels (>) et logique || (slide 66)
function estCritique($cpu, $ram) {
    return ($cpu > 85 || $ram > 90);
}

// Fonction qui retourne l'état (texte) d'un serveur
// Conditions if / elseif / else (slide 67)
function getEtat($cpu, $ram, $score) {
    if (estCritique($cpu, $ram)) {
        return "CRITIQUE";
    } elseif ($score >= 50) {
        return "OK";
    } else {
        return "ATTENTION";
    }
}

// Fonction qui retourne la couleur de fond de la ligne (conditionnel)
// Priorité: offline (gris) > critique (rouge) > score>=50 (vert) > sinon (orange)
function getCouleur($status, $cpu, $ram, $score) {
    if ($status == "0") {                 // opérateur d'égalité == (slide 66)
        return "rgb(200,200,200)";        // gris
    } elseif (estCritique($cpu, $ram)) {  // appel de fonction (slide 71)
        return "rgb(255,180,180)";        // rouge
    } elseif ($score >= 50) {
        return "rgb(180,255,180)";        // vert
    } else {
        return "rgb(255,220,150)";        // orange
    }
}

// Variables pour le résumé (types primitifs, slide 60)
$totalOnline = 0;       // entier : nombre de serveurs online
$sommeScores = 0;       // réel   : somme des scores
$meilleurNom = "";      // chaîne : nom du meilleur serveur
$meilleurScore = null;  // null   : pas encore de meilleur score (slide 60)
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>
<body>
    <!-- Code HTML mélangé avec du PHP (slides 27 et 58) -->
    <!-- Tableau avec id="table1" et border="1" -->
    <table id="table1" border="1">
        <tr>
            <th>Serveur</th>
            <th>CPU%</th>
            <th>RAM%</th>
            <th>Status</th>
            <th>Score</th>
            <th>État</th>
        </tr>
        <?php
        // Boucle foreach sur un tableau associatif: $nom = clé, $infos = valeur (slide 69)
        foreach ($serveurs as $nom => $infos) {

            // Accès au contenu d'un tableau associatif par sa clé (slide 64)
            $cpu    = $infos['cpu'];
            $ram    = $infos['ram'];
            $status = $infos['status'];

            // Appels de fonctions (slide 71)
            $score   = calculerScore($cpu, $ram);
            $etat    = getEtat($cpu, $ram, $score);
            $couleur = getCouleur($status, $cpu, $ram, $score);

            // Condition if/else pour le texte du status (slide 67)
            if ($status == "1") {
                $statusTexte = "online";
                $totalOnline++;           // incrémentation ++ (slide 66)
            } else {
                $statusTexte = "offline";
            }

            // Cumul pour le score moyen (affectation et opérateur +, slides 59 et 66)
            $sommeScores = $sommeScores + $score;

            // Recherche du meilleur score (condition + opérateurs, slides 66-67)
            if ($meilleurScore === null || $score > $meilleurScore) {
                $meilleurScore = $score;
                $meilleurNom   = $nom;
            }

            // Affichage de la ligne: echo + concaténation (slides 60-61)
            // Le background-color est appliqué sur le tr (CSS inline)
            echo "<tr class='row' style='background-color:" . $couleur . ";'>";
            echo "    <td class='serveur'>" . $nom . "</td>";
            echo "    <td class='cpu'>" . $cpu . "</td>";
            echo "    <td class='ram'>" . $ram . "</td>";
            echo "    <td class='status'>" . $statusTexte . "</td>";
            echo "    <td class='score'>" . $score . "</td>";
            echo "    <td class='etat'>" . $etat . "</td>";
            echo "</tr>";
        }

        // Score moyen sur l'ensemble des serveurs
        // count() est une fonction native sur les tableaux (slide 65)
        $scoreMoyen = $sommeScores / count($serveurs);
        ?>
    </table>

    <h3>Résumé</h3>
    <!-- Écriture de variables PHP dans le HTML avec echo (slides 25 et 60) -->
    <p>Serveurs online: <span id="total_online_servers"><?php echo $totalOnline; ?></span></p>
    <p>Score moyen: <span id="moy_scores"><?php echo $scoreMoyen; ?></span></p>
    <p>Meilleur serveur: <span id="best_serv"><?php echo $meilleurNom . " (" . $meilleurScore . ")"; ?></span></p>
</body>
</html>
