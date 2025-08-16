
<?php

// Récupération du numéro de l'étape en cours
if (empty($_GET['pagecom']) or ! is_numeric($_GET['pagecom'])) {
    define('NUM_PAGE', 1);
} else {
    // En situation réelle, il faudrait vérifier l'existence de cette page
    define('NUM_PAGE', intval($_GET['pagecom']));
}

// Déclaration de la variable de session
if (empty($_SESSION['formtransfert'])) {
    $_SESSION['formtransfert'] = array();
}

switch (NUM_PAGE) {

    case 2:

        // Récupération des informations du formulaire précédent
        if (!empty($_POST)) {
            $_SESSION['formtransfert'][NUM_PAGE - 1] = array(
//                
                'idhopital' => trim(htmlspecialchars($_POST["idhopital"])),
                'iduser' => trim(htmlspecialchars($_POST["iduser"])),
//                'dateEnreg' => trim(htmlspecialchars($_POST["dateEnreg"])),
//                'etat' => trim(htmlspecialchars($_POST["etat"]))
            );
        }

        require('sfhpages/sfhtransfert/form_terminer.php');
        break;

    case 1:
    default:
        // Valeurs par défaut
        if (empty($_SESSION['formtransfert'][NUM_PAGE])) {

            $_SESSION['formtransfert'][NUM_PAGE] = array(
                'idhopital' => '',
                'iduser' => '',
//             
            );
        }
        require('sfhpages/sfhtransfert/form_ajouter_transfert.php');
        break;
}