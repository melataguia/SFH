<?php

if (isset($_REQUEST["idville"])) {
    $id = $_REQUEST["idville"];
    $rslt = $con->query("select * from ville as v left join region as r on v.idregion=r.idregion where  v.idville='" . 
            $id . "'") or die(mysqli_error($con));
    $row = mysqli_fetch_assoc($rslt);
// Récupération du numéro de l'étape en cours
    if (empty($_GET['pagecom']) or ! is_numeric($_GET['pagecom'])) {
        define('NUM_PAGE', 1);
    } else {
        // En situation réelle, il faudrait vérifier l'existence de cette page
        define('NUM_PAGE', intval($_GET['pagecom']));
    }
// Déclaration de la variable de session
    if (empty($_SESSION['formvillee'])) {
        $_SESSION['formvillee'] = array();
    }
    if (empty($_SESSION['formvillee'])) {
        $_SESSION['formvillee'] = array();
        $_SESSION['formvillee'][1] = array(
            'idville' => $_GET["idville"],
            'libv' => $row["nomV"],
            'idregion' => $row["idregion"]
        );
    }


    switch (NUM_PAGE) {

        case 2:

            // Récupération des successrmations du formulaire précédent
            if (!empty($_POST)) {

                $_SESSION['formvillee'][NUM_PAGE - 1] = array(
                    'idville' => $_GET["idville"],
                    'libv' => trim(htmlspecialchars($_POST["libv"])),
                    'idregion' => trim(htmlspecialchars($_POST["paysv"]))
                );
            }
            require('stagetppages/stagetpville/pourediteruneville/form_terminer.php');
            break;

        case 1:
        default:
            // Valeurs par défaut
            if (empty($_SESSION['formvillee'][NUM_PAGE])) {
                $_SESSION['formvillee'][NUM_PAGE] = array(
                    'idville' => $_GET["idville"],
                    'libv' => $row["nomV"],
                    'idregion' => $row["idregion"]
                );
            } else if (($_SESSION['formvillee'][1]['idville'] != $_GET["idville"])) {
                $_SESSION['formvillee'][NUM_PAGE] = array(
                    'idville' => $_GET["idville"],
                    'libv' => $row["nomV"],
                    'idregion' => $row["idregion"]
                );
            }
            require('stagetppages/stagetpville/pourediteruneville/form_editer_ville.php');
            break;
    }
}