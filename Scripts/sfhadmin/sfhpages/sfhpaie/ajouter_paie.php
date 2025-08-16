
<?php

// Récupération du numéro de l'étape en cours
if (empty($_GET['pagecom']) or ! is_numeric($_GET['pagecom'])) {
    define('NUM_PAGE', 1);
} else {
    // En situation réelle, il faudrait vérifier l'existence de cette page
    define('NUM_PAGE', intval($_GET['pagecom']));
}

// Déclaration de la variable de session
if (empty($_SESSION['formpaie'])) {
    $_SESSION['formpaie'] = array();
}

switch (NUM_PAGE) {

    case 2:

        // Récupération des informations du formulaire précédent
        if (!empty($_POST)) {
            $_SESSION['formpaie'][NUM_PAGE - 1] = array(

                'ge' => trim(htmlspecialchars($_POST["genre"])),

//                'dateEnreg' => trim(htmlspecialchars($_POST["dateEnreg"])),
//                'etat' => trim(htmlspecialchars($_POST["etat"]))
            );
        }

        require('sfhpages/sfhpaie/form_terminer.php');
        break;

    case 1:
    default:
        // Valeurs par défaut
        if (empty($_SESSION['formpaie'][NUM_PAGE])) {

            $_SESSION['formpaie'][NUM_PAGE] = array(
                'ge' => '', 
            );
        }
        require('sfhpages/sfhpaie/form_ajouter_paie.php');
        break;
}