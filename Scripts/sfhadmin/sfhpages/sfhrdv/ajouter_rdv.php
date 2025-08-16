
<?php

// Récupération du numéro de l'étape en cours
if (empty($_GET['pagecom']) or ! is_numeric($_GET['pagecom'])) {
    define('NUM_PAGE', 1);
} else {
    // En situation réelle, il faudrait vérifier l'existence de cette page
    define('NUM_PAGE', intval($_GET['pagecom']));
}

// Déclaration de la variable de session
if (empty($_SESSION['formrdv'])) {
    $_SESSION['formrdv'] = array();
}

switch (NUM_PAGE) {

    case 2:

        // Récupération des informations du formulaire précédent
        if (!empty($_POST)) {
            $_SESSION['formrdv'][NUM_PAGE - 1] = array(
//                
                'iduser' => trim(htmlspecialchars($_POST["iduser"])),
                'iduser' => trim(htmlspecialchars($_POST["iduser"])),
                'motif' => trim(htmlspecialchars($_POST["motif"])),
                'dateRdv' => trim(htmlspecialchars($_POST["dateRdv"]))
                
//                'dateEnreg' => trim(htmlspecialchars($_POST["dateEnreg"])),
//                'etat' => trim(htmlspecialchars($_POST["etat"]))
            );
        }

        require('sfhpages/sfhrdv/form_terminer.php');
        break;

    case 1:
    default:
        // Valeurs par défaut
        if (empty($_SESSION['formrdv'][NUM_PAGE])) {

            $_SESSION['formrdv'][NUM_PAGE] = array(
                'iduser' => '',
                'iduser' => '',
                'motif' => '',
                'dateRdv' => ''
//             
            );
        }
        require('sfhpages/sfhrdv/form_ajouter_rdv.php');
        break;
}