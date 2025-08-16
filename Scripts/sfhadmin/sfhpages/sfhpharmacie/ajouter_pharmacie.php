
<?php

// Récupération du numéro de l'étape en cours
if (empty($_GET['pagecom']) or ! is_numeric($_GET['pagecom'])) {
    define('NUM_PAGE', 1);
} else {
    // En situation réelle, il faudrait vérifier l'existence de cette page
    define('NUM_PAGE', intval($_GET['pagecom']));
}

// Déclaration de la variable de session
if (empty($_SESSION['forphar'])) {
    $_SESSION['forphar'] = array();
}

switch (NUM_PAGE) {

    case 2:

        // Récupération des informations du formulaire précédent
        if (!empty($_POST)) {
            $_SESSION['forphar'][NUM_PAGE - 1] = array(
//                'idhopital' => trim(htmlspecialchars($_POST["idhopital"])),
                'nompharmacie' => trim(htmlspecialchars($_POST["nompharmacie"])),
                'adressepharmacie' => trim(htmlspecialchars($_POST["nompharmacie"])),
                'telpharmacie' => trim(htmlspecialchars($_POST["email"])),
                'nomquartierp' => trim(htmlspecialchars($_POST["sexe"])),
                'horaire' => trim(htmlspecialchars($_POST["telephone"])),
                'latitude' => trim(htmlspecialchars($_POST["dateNaissance"])),
                'longitude' => trim(htmlspecialchars($_POST["etude"])),
                'carte' => trim(htmlspecialchars($_POST["login"]))
                
                 
               
                
                
//                'dateEnreg' => trim(htmlspecialchars($_POST["dateEnreg"])),
//                'etat' => trim(htmlspecialchars($_POST["etat"]))
            );
        }

        require('sfhpages/sfhpharmacie/form_terminer.php');
        break;

    case 1:
    default:
        // Valeurs par défaut
        if (empty($_SESSION['forphar'][NUM_PAGE])) {

            $_SESSION['forphar'][NUM_PAGE] = array(
//              'idhopital' => '',
                'nompharmacie' => '',
                'adressepharmacie' => '',
                'telpharmacie' => '',
                'nomquartierp' => '',
                'horaire' => '',
                'latitude' => '',
                'longitude' => '',
                'carte' => '',
                
               
               
                
                
//                   'dateEnreg' => '',
//                'etat' => ''
                
//             
            );
        }
        require('sfhpages/sfhpharmacie/form_ajouter_pharmacie.php');
        break;
}