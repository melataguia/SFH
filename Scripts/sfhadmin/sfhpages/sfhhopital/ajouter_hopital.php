
<?php

// Récupération du numéro de l'étape en cours
if (empty($_GET['pagecom']) or ! is_numeric($_GET['pagecom'])) {
    define('NUM_PAGE', 1);
} else {
    // En situation réelle, il faudrait vérifier l'existence de cette page
    define('NUM_PAGE', intval($_GET['pagecom']));
}

// Déclaration de la variable de session
if (empty($_SESSION['formhopital'])) {
    $_SESSION['formhopital'] = array();
}

switch (NUM_PAGE) {

    case 2:

        // Récupération des informations du formulaire précédent
        if (!empty($_POST)) {
            $_SESSION['formhopital'][NUM_PAGE - 1] = array(
//                'idhopital' => trim(htmlspecialchars($_POST["idhopital"])),
                'pays' => trim(htmlspecialchars($_POST["pays"])),
                'nomh' => trim(htmlspecialchars($_POST["nomh"])),
                'adresse' => trim(htmlspecialchars($_POST["adresse"])),
                'boitePostale' => trim(htmlspecialchars($_POST["boitePostale"])),
                
                'region' => trim(htmlspecialchars($_POST["region"])),
                'ville' => trim(htmlspecialchars($_POST["ville"])),
                
//                'dateEnreg' => trim(htmlspecialchars($_POST["dateEnreg"])),
//                'etat' => trim(htmlspecialchars($_POST["etat"]))
            );
        }

        require('sfhpages/sfhhopital/form_terminer.php');
        break;

    case 1:
    default:
        // Valeurs par défaut
        if (empty($_SESSION['formhopital'][NUM_PAGE])) {

            $_SESSION['formhopital'][NUM_PAGE] = array(
//                'idhopital' => '',
                'nomh' => '',
                'pays' => '',
                'region' => '',
                'ville' => '',
                'adresse' => '',
                'boitePostale' => '',
//                'dateEnreg' => '',
//                'etat' => ''
            );
        }
        require('sfhpages/sfhhopital/form_ajouter_hopital.php');
        break;
}