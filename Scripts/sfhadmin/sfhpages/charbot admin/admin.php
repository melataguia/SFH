
<?php

// Récupération du numéro de l'étape en cours
if (empty($_GET['pagecom']) or ! is_numeric($_GET['pagecom'])) {
    define('NUM_PAGE', 1);
} else {
    // En situation réelle, il faudrait vérifier l'existence de cette page
    define('NUM_PAGE', intval($_GET['pagecom']));
}

// Déclaration de la variable de session
if (empty($_SESSION['formmedecin'])) {
    $_SESSION['formmedecin'] = array();
}

switch (NUM_PAGE) {

    case 2:

        // Récupération des informations du formulaire précédent
        if (!empty($_POST)) {
            $_SESSION['formmedecin'][NUM_PAGE - 1] = array(
//                'idhopital' => trim(htmlspecialchars($_POST["idhopital"])),
                'queries' => trim(htmlspecialchars($_POST["queries"])),
                'replies' => trim(htmlspecialchars($_POST["replies"]))
            );
        }

        require('sfhpages/charbot admin/bot1.php');
        break;

    case 1:
    default:
        // Valeurs par défaut
        if (empty($_SESSION['formmedecin'][NUM_PAGE])) {

            $_SESSION['formmedecin'][NUM_PAGE] = array(
                'queries' => '',
                'replies' => '',    
            );
        }
        require('sfhpages/charbot admin/bd.php');
        break;
}