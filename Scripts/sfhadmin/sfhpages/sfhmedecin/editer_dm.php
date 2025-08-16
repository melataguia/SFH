<?php

if (isset($_REQUEST["iddossierMedical"])) {
    $id = $_REQUEST["iddossierMedical"];
    $rslt = $ent->query("select * from dossierMedical where iddossierMedical='" . $id . "'") or die(mysqli_error($ent));
    $row = mysqli_fetch_assoc($rslt);
// R�cup�ration du num�ro de l'�tape en cours
    if (empty($_GET['pagecom']) or ! is_numeric($_GET['pagecom'])) {
        define('NUM_PAGE', 1);
    } else {
        // En situation r�elle, il faudrait v�rifier l'existence de cette page
        define('NUM_PAGE', intval($_GET['pagecom']));
    }

// D�claration de la variable de session
    if (empty($_SESSION['formdm'])) {
        $_SESSION['formdm'] = array();
    }

    if (empty($_SESSION['formdm'])) {
        $_SESSION['formdm'] = array();
        $_SESSION['formdm'][1] = array(
           'iddossierMedical' => $_GET["iddossierMedical"],
//            'sexe' => $row["sexe"],
//            'dateNaissance' => $row["dateNaissance"],
//            'age' => $row["age"],
////            'groupeSanguin' => $row["groupeSanguin"],
////            'facteurRhesus' => $row["facteurRhesus"],
//            'taille' => $row["taille"],
//            'poids' => $row["poids"],
//            'preTraitements' => $row["preTraitements"],
//            'allergies' => $row["allergies"],
//            'maladies' => $row["maladies"],
//            'plainte' => $row["plainte"],
            'diagnostic' => $row["diagnostic"],
        );
    }


    switch (NUM_PAGE) {

        case 2:

            // R�cup�ration des informations du formulaire pr�c�dent
            if (!empty($_POST)) {

                $_SESSION['formdm'][NUM_PAGE - 1] = array(
                    'iddossierMedical' => $_REQUEST["iddossierMedical"],
                    
//                    'sexe' => trim(htmlspecialchars($_POST["sexe"])),
//                    'dateNaissance' => trim(htmlspecialchars($_POST["dateNaissance"])),
//                    'age' => trim(htmlspecialchars($_POST["age"])),
//                    'groupeSanguin' => trim(htmlspecialchars($_POST["groupeSanguin"])),
//                    'facteurRhesus' => trim(htmlspecialchars($_POST["facteurRhesus"])),
//                    'taille' => trim(htmlspecialchars($_POST["taille"])),
//                    'poids' => trim(htmlspecialchars($_POST["poids"])),
//                    'preTraitements' => trim(htmlspecialchars($_POST["preTraitements"])),
//                    'allergies' => trim(htmlspecialchars($_POST["allergies"])),
//                    'maladies' => trim(htmlspecialchars($_POST["maladies"])),
//                    'plainte' => trim(htmlspecialchars($_POST["plainte"])),
                    'diagnostic' => trim(htmlspecialchars($_POST["diagnostic"]))
                );
            }
            require('sfhpages/sfhmedecin/form_editer_terminerdm.php');
            break;

        case 1:
        default:
            // Valeurs par d�faut
            if (empty($_SESSION['formdm'][NUM_PAGE])) {
                $_SESSION['formdm'][NUM_PAGE] = array(
                    'iddossierMedical' => $_GET["iddossierMedical"],
//                    'idhopital' => $_GET["idhopital"],
//                    'sexe' => $row["sexe"],
//                    'dateNaissance' => $row["dateNaissance"],
//                    'age' => $row["age"],
//                    'groupeSanguin' => $row["groupeSanguin"],
//                    'facteurRhesus' => $row["facteurRhesus"],
//                    'taille' => $row["taille"],
//                    'poids' => $row["poids"],
//                    'preTraitements' => $row["preTraitements"],
//                    'allergies' => $row["allergies"],
//                    'maladies' => $row["maladies"],
//                    'plainte' => $row["plainte"],
                    'diagnostic' => $row["diagnostic"]
                );
            } else if (($_SESSION['formdm'][1]['iddossierMedical'] != $_GET["iddossierMedical"])) {
                $_SESSION['formdm'][NUM_PAGE] = array(
                    'iddossierMedical' => $_GET["iddossierMedical"],
//                    'idhopital' => $row["idhopital"],
//                    'sexe' => $row["sexe"],
//                    'dateNaissance' => $row["dateNaissance"],
//                    'age' => $row["age"],
//                    'groupeSanguin' => $row["groupeSanguin"],
//                    'facteurRhesus' => $row["facteurRhesus"],
//                    'taille' => $row["taille"],
//                    'poids' => $row["poids"],
//                    'preTraitements' => $row["preTraitements"],
//                    'allergies' => $row["allergies"],
//                    'maladies' => $row["maladies"],
//                    'plainte' => $row["plainte"],
                    'diagnostic' => $row["diagnostic"],
                );
            }
            require('sfhpages/sfhmedecin/form_editer_dm.php');
            break;
    }
}