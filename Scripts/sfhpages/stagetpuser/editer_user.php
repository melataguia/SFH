<?php

if (isset($_REQUEST["iduser"])) {
    $id = $_REQUEST["iduser"];
    $rslt = $con->query("select * from user where iduser='" . $id . "'") or die(mysqli_error($con));
    $row = mysqli_fetch_assoc($rslt);
// R�cup�ration du num�ro de l'�tape en cours
    if (empty($_GET['pagecom']) or ! is_numeric($_GET['pagecom'])) {
        define('NUM_PAGE', 1);
    } else {
        // En situation r�elle, il faudrait v�rifier l'existence de cette page
        define('NUM_PAGE', intval($_GET['pagecom']));
    }

// D�claration de la variable de session
    if (empty($_SESSION['formusere'])) {
        $_SESSION['formusere'] = array();
    }

    if (empty($_SESSION['formusere'])) {
        $_SESSION['formusere'] = array();
        $_SESSION['formusere'][1] = array(
            'iduser' => $_GET["iduser"],
            'role' => $row["role"],
            'prenom' => $row["prenom"],
            'login' => $row["login"],
            'pass' => $row["pass"],
            'dateuser' => $row["dateuser"],
            'nom' => $row["nom"]
        );
    }


    switch (NUM_PAGE) {

        case 2:

            // R�cup�ration des informations du formulaire pr�c�dent
            if (!empty($_POST)) {

                $_SESSION['formusere'][NUM_PAGE - 1] = array(
                    'iduser' => $_GET["iduser"],
                    'role' => trim(htmlspecialchars($_POST["role"])),
                    'prenom' => trim(htmlspecialchars($_POST["prenom"])),
                    'login' => trim(htmlspecialchars($_POST["login"])),
                    'pass' => trim(htmlspecialchars($_POST["pass"])),
                    'dateuser' => trim(htmlspecialchars($_POST["dateuser"])),
                    'nom' => trim(htmlspecialchars($_POST["nom"]))        
                    );
            }
            require('stagetppages/stagetpuser/form_editer_terminer.php');
            break;

        case 1:
        default:
            // Valeurs par d�faut
            if (empty($_SESSION['formusere'][NUM_PAGE])) {
                $_SESSION['formusere'][NUM_PAGE] = array(
                    'iduser' => $_GET["iduser"],
                    'role' => $row["role"],
                    'prenom' => $row["prenom"],
                    'login' => $row["login"],
                    'pass' => $row["pass"],
                    'dateuser' => $row["dateuser"],
                    'nom' => $row["nom"]
                        );
                
            } else if (($_SESSION['formusere'][1]['iduser'] != $_GET["iduser"])) {
                $_SESSION['formusere'][NUM_PAGE] = array(
                    'iduser' => $_GET["iduser"],
                    'role' => $row["role"],
                    'prenom' => $row["prenom"],
                    'login' => $row["login"],
                    'pass' => $row["pass"],
                    'dateuser' => $row["dateuser"],
                    'nom' => $row["nom"]
                );
            }
            require('stagetppages/stagetpuser/form_editer_user.php');
            break;
    }
}