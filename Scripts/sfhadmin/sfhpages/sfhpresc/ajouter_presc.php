
<?php

// Récupération du numéro de l'étape en cours
if (empty($_GET['pagecom']) or ! is_numeric($_GET['pagecom'])) {
    define('NUM_PAGE', 1);
} else {
    // En situation réelle, il faudrait vérifier l'existence de cette page
    define('NUM_PAGE', intval($_GET['pagecom']));
}

// Déclaration de la variable de session
if (empty($_SESSION['formpresc'])) {
    $_SESSION['formpresc'] = array();
}

switch (NUM_PAGE) {

    case 2:

        // Récupération des informations du formulaire précédent
        if (!empty($_POST)) {
            $_SESSION['formpresc'][NUM_PAGE - 1] = array(
//                
                'iduser' => trim(htmlspecialchars($_POST["iduser"])),
                'Med_iduser' => trim(htmlspecialchars($_POST["Med_iduser"])),
                'genre' => trim(htmlspecialchars($_POST["genre"])),
                'libellePrescription' => trim(htmlspecialchars($_POST["libellePrescription"])),
                'datePresc' => trim(htmlspecialchars($_POST["datePresc"])),
                
//                'dateEnreg' => trim(htmlspecialchars($_POST["dateEnreg"])),
//                'etat' => trim(htmlspecialchars($_POST["etat"]))
            );
        }

        require('sfhpages/sfhpresc/form_terminer.php');
        break;

    case 1:
    default:
        // Valeurs par défaut
        if (empty($_SESSION['formpresc'][NUM_PAGE])) {

            $_SESSION['formpresc'][NUM_PAGE] = array(
                'iduser' => '',
                'Med_iduser' => '',
                'genre' => '',
                'libellePrescription' => '',
                'datePresc' => ''
//             
            );
        }
        require('sfhpages/sfhpresc/form_ajouter_presc.php');
        break;
}