
<?php

// Récupération du numéro de l'étape en cours
if (empty($_GET['pagecom']) or ! is_numeric($_GET['pagecom'])) {
    define('NUM_PAGE', 1);
} else {
    // En situation réelle, il faudrait vérifier l'existence de cette page
    define('NUM_PAGE', intval($_GET['pagecom']));
}

// Déclaration de la variable de session
if (empty($_SESSION['formdm'])) {
    $_SESSION['formdm'] = array();
}

switch (NUM_PAGE) {

    case 2:

        // Récupération des informations du formulaire précédent
        if (!empty($_POST)) {
            $_SESSION['formdm'][NUM_PAGE - 1] = array(
                
                
//               'idhopital' => trim(htmlspecialchars($_POST["idhopital"])),
                'sexe' => trim(htmlspecialchars($_POST["sexe"])),
                'dateNaissance' => trim(htmlspecialchars($_POST["dateNaissance"])),
                'age' => trim(htmlspecialchars($_POST["age"])),
                'groupeSanguin' => trim(htmlspecialchars($_POST["groupeSanguin"])),
                'facteurRhesus' => trim(htmlspecialchars($_POST["facteurRhesus"])),
                'taille' => trim(htmlspecialchars($_POST["taille"])),
                'poids' => trim(htmlspecialchars($_POST["poids"])),
                'preTraitements' => trim(htmlspecialchars($_POST["preTraitements"])),
                'allergies' =>trim(htmlspecialchars($_POST["allergies"])),
                'maladies' => trim(htmlspecialchars($_POST["maladies"])),
                 'plainte' => trim(htmlspecialchars($_POST["plainte"])),
                
               
                 
//                'fonction' => trim(htmlspecialchars($_POST["fonction"]))
                 
               
                
                
//                'dateJ' => trim(htmlspecialchars($_POST["dateEnreg"])),
//                'etat' => trim(htmlspecialchars($_POST["etat"]))
            );
        }

        require('sfhpages/sfhdm/form_terminer.php');
        break;

    case 1:
    default:
        // Valeurs par défaut
        if (empty($_SESSION['formdm'][NUM_PAGE])) {

            $_SESSION['formdm'][NUM_PAGE] = array(
//              'idhopital' => '',
                'sexe' => '',
                'dateNaissance' => '',
                'age' => '',
                'groupeSanguin' => '',
                'facteurRhesus' => '',
                'taille' => '',
                'poids' => '',
                'preTraitements' => '',
                'allergies' => '',
//                'hopital' => '',
                'maladies' => '',
                'plainte' => '',
                
                
               
               
                
                
//                   'dateJ' => '',
//                'etat' => ''
                
//             
            );
        }
        require('sfhpages/sfhdm/form_ajouter_dm.php');
        break;
}