
<?php

// Récupération du numéro de l'étape en cours
if (empty($_GET['pagecom']) or ! is_numeric($_GET['pagecom'])) {
    define('NUM_PAGE', 1);
} else {
    // En situation réelle, il faudrait vérifier l'existence de cette page
    define('NUM_PAGE', intval($_GET['pagecom']));
}

// Déclaration de la variable de session
if (empty($_SESSION['formuser'])) {
    $_SESSION['formuser'] = array();
}

switch (NUM_PAGE) {

    case 2:

        // Récupération des informations du formulaire précédent
        if (!empty($_POST)) {
            $_SESSION['formuser'][NUM_PAGE - 1] = array(
//                'iduser' => trim(htmlspecialchars($_POST["iduser"])),
                'role' => trim(htmlspecialchars($_POST["role"])),
                'prenom' => trim(htmlspecialchars($_POST["prenom"])),
                'login' => trim(htmlspecialchars($_POST["login"])),
                'pass' => trim(htmlspecialchars($_POST["pass"])),
                'dateuser' => trim(htmlspecialchars($_POST["dateuser"])),
                'nom' => trim(htmlspecialchars($_POST["nom"]))
            );
        }

        require('stagetppages/stagetpuser/form_terminer.php');
        break;

    case 1:
    default:
        // Valeurs par défaut
        if (empty($_SESSION['formuser'][NUM_PAGE])) {

            $_SESSION['formuser'][NUM_PAGE] = array(
                'role' => '',
                'prenom' => '',
                'login' => '',
                'pass' => '',
                'dateuser' => '',
                'nom' => ''
            );
        }
        require('stagetppages/stagetpuser/form_ajouter_user.php');
        break;
}