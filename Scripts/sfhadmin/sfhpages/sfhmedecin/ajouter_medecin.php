
<?php

// Récupération du numéro de l'étape en cours
if (empty($_GET['pagecom']) or ! is_numeric($_GET['pagecom'])) {
    define('NUM_PAGE', 1);
} else {
    // En situation réelle, il faudrait vérifier l'existence de cette page
    define('NUM_PAGE', intval($_GET['pagecom']));
}

// Déclaration de la variable de session
if (empty($_SESSION['formedecin'])) {
    $_SESSION['formedecin'] = array();
}

switch (NUM_PAGE) {

    case 2:

        // Récupération des informations du formulaire précédent
        if (!empty($_POST)) {
            $_SESSION['formedecin'][NUM_PAGE - 1] = array(
//                'idhopital' => trim(htmlspecialchars($_POST["idhopital"])),
                'nom' => trim(htmlspecialchars($_POST["nom"])),
                'prenom' => trim(htmlspecialchars($_POST["prenom"])),
                'email' => trim(htmlspecialchars($_POST["email"])),
                'sexe' => trim(htmlspecialchars($_POST["sexe"])),
                'telephone' => trim(htmlspecialchars($_POST["telephone"])),
                'dateNaissance' => trim(htmlspecialchars($_POST["dateNaissance"])),
                'etude' => trim(htmlspecialchars($_POST["etude"])),
                'login' => trim(htmlspecialchars($_POST["login"])),
                'password' => sha1(htmlspecialchars($_POST["password"])),
                'pays' => trim(htmlspecialchars($_POST["pays"])),
                'anneexperience' => trim(htmlspecialchars($_POST["anneexperience"])),
                 'role' => trim(htmlspecialchars($_POST["role"])),
                'fonction' => trim(htmlspecialchars($_POST["fonction"]))
                 
               
                
                
//                'dateEnreg' => trim(htmlspecialchars($_POST["dateEnreg"])),
//                'etat' => trim(htmlspecialchars($_POST["etat"]))
            );
        }

        require('sfhpages/sfhmedecin/form_terminer.php');
        break;

    case 1:
    default:
        // Valeurs par défaut
        if (empty($_SESSION['formedecin'][NUM_PAGE])) {

            $_SESSION['formedecin'][NUM_PAGE] = array(
//              'idhopital' => '',
                'nom' => '',
                'prenom' => '',
                'email' => '',
                'sexe' => '',
                'telephone' => '',
                'dateNaissance' => '',
                'etude' => '',
                'login' => '',
                'password' => '',
                'pays' => '',
                'anneexperience' => '',
//                'hopital' => '',
                'role' => '',
               
               
                'fonction' => '',
                
//                   'dateEnreg' => '',
//                'etat' => ''
                
//             
            );
        }
        require('sfhpages/sfhmedecin/form_ajouter_medecin.php');
        break;
}