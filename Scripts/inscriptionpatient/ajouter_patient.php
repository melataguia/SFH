
<?php

// Récupération du numéro de l'étape en cours
if (empty($_GET['pagecom']) or ! is_numeric($_GET['pagecom'])) {
    define('NUM_PAGE', 1);
} else {
    // En situation réelle, il faudrait vérifier l'existence de cette page
    define('NUM_PAGE', intval($_GET['pagecom']));
}

// Déclaration de la variable de session
if (empty($_SESSION['formpatient'])) {
    $_SESSION['formpatient'] = array();
}

switch (NUM_PAGE) {

    case 2:

        // Récupération des informations du formulaire précédent
        if (!empty($_POST)) {
            $_SESSION['formpatient'][NUM_PAGE - 1] = array(
//                'idhopital' => trim(htmlspecialchars($_POST["idhopital"])),
                'nom' => trim(htmlspecialchars($_POST["nom"])),
                'prenom' => trim(htmlspecialchars($_POST["prenom"])),
                'email' => trim(htmlspecialchars($_POST["email"])),
                'sexe' => trim(htmlspecialchars($_POST["sexe"])),
                'telephone' => trim(htmlspecialchars($_POST["telephone"])),
                'dateNaissance' => trim(htmlspecialchars($_POST["dateNaissance"])),
                'login' => trim(htmlspecialchars($_POST["login"])),
                'password' => sha1(htmlspecialchars($_POST["password"])),
                'pays' => trim(htmlspecialchars($_POST["pays"])),
//                'fonction' => trim(htmlspecialchars($_POST["fonction"])),
//                'hopital' => trim(htmlspecialchars($_POST["hopital"])),
                'role' => trim(htmlspecialchars($_POST["role"]))
//                'dateEnreg' => trim(htmlspecialchars($_POST["dateEnreg"])),
//                'etat' => trim(htmlspecialchars($_POST["etat"]))
            );
        }

        require('inscriptionpatient/form_terminer.php');
        break;

    case 1:
    default:
        // Valeurs par défaut
        if (empty($_SESSION['formpatient'][NUM_PAGE])) {

            $_SESSION['formpatient'][NUM_PAGE] = array(
//                'idhopital' => '',
                'nom' => '',
                'prenom' => '',
                'email' => '',
                'sexe' => '',
                'telephone' => '',
                'dateNaissance' => '',
                'login' => '',
                'password' => '',
                'pays' => '',
//                'fonction' => '',
//                'hopital' => '',
                'role' => ''
//                'dateEnreg' => '',
            );
        }
        require('inscriptionpatient/form_ajouter_patient.php');
        break;
}