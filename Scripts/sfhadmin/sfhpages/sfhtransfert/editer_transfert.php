<?php

if (isset($_REQUEST["iduser"])) {
    $id = $_REQUEST["iduser"];
    $rslt = $ent->query("select * from medecinhopital where iduser='" . $id . "'") or die(mysqli_error($ent));
    $row = mysqli_fetch_assoc($rslt);
// R�cup�ration du num�ro de l'�tape en cours
    if (empty($_GET['pagecom']) or ! is_numeric($_GET['pagecom'])) {
        define('NUM_PAGE', 1);
    } else {
        // En situation r�elle, il faudrait v�rifier l'existence de cette page
        define('NUM_PAGE', intval($_GET['pagecom']));
    }

// D�claration de la variable de session
    if (empty($_SESSION['formtransfert'])) {
        $_SESSION['formtransfert'] = array();
    }

    if (empty($_SESSION['formtransfert'])) {
        $_SESSION['formtransfert'] = array();
        $_SESSION['formtransfert'][1] = array(
            'iduser' => $_GET["iduser"],
            'idhopital' => $_GET["idhopital"]
            
        );
    }


    switch (NUM_PAGE) {

        case 2:

            // R�cup�ration des informations du formulaire pr�c�dent
            if (!empty($_GET)) {

                $_SESSION['formtransfert'][NUM_PAGE - 1] = array(
//                    'iduser' => trim(htmlspecialchars($_GET["iduser"])),
//                    'idhopital' => $_REQUEST["idhopital"],
                    'idhopital' => trim(htmlspecialchars($_GET["idhopital"])),
                    
                );
            }
            require('sfhpages/sfhtransfert/form_editer_terminer.php');
            break;

        case 1:
        default:
            // Valeurs par d�faut
            if (empty($_SESSION['formtransfert'][NUM_PAGE])) {
                $_SESSION['formtransfert'][NUM_PAGE] = array(
                    'iduser' => $_GET["iduser"],
//                    'idhopital' => $_GET["idhopital"],
                    'idhopital' => $_GET["idhopital"]
                    
                );
            } else if (($_SESSION['formtransfert'][1]['iduser'] != $_GET["iduser"]) and ($_SESSION['formtransfert'][1]['idhopital'] != $_GET["idhopital"])) {
                $_SESSION['formtransfert'][NUM_PAGE] = array(
                    'iduser' => $_GET["iduser"],
                    'idhopital' => $_GET["idhopital"]
                    
//                    'idhopital' => $row["idhopital"],
                    
                );
            }
            require('sfhpages/sfhtransfert/form_editer_transfert.php');
            break;
    }
}