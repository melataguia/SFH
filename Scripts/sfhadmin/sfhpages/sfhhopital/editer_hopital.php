<?php

if (isset($_REQUEST["idhopital"])) {
    $id = $_REQUEST["idhopital"];
    $rslt = $ent->query("select * from hopital where idhopital='" . $id . "'") or die(mysqli_error($ent));
    $row = mysqli_fetch_assoc($rslt);
// R�cup�ration du num�ro de l'�tape en cours
    if (empty($_GET['pagecom']) or ! is_numeric($_GET['pagecom'])) {
        define('NUM_PAGE', 1);
    } else {
        // En situation r�elle, il faudrait v�rifier l'existence de cette page
        define('NUM_PAGE', intval($_GET['pagecom']));
    }

// D�claration de la variable de session
    if (empty($_SESSION['formhopital'])) {
        $_SESSION['formhopital'] = array();
    }

    if (empty($_SESSION['formhopital'])) {
        $_SESSION['formhopital'] = array();
        $_SESSION['formhopital'][1] = array(
            'idhopital' => $_GET["idhopital"],
            'pays' => $row["pays"],
            'nomh' => $row["nomh"],
            'adresse' => $row["adresse"],
            'boitePostale' => $row["boitePostale"],
            'region' => $row["region"],
            'ville' => $row["ville"]
        );
    }


    switch (NUM_PAGE) {

        case 2:

            // R�cup�ration des informations du formulaire pr�c�dent
            if (!empty($_POST)) {

                $_SESSION['formhopital'][NUM_PAGE - 1] = array(
                    'idhopital' => $_REQUEST["idhopital"],
                    'pays' => trim(htmlspecialchars($_POST["pays"])),
                    'nomh' => trim(htmlspecialchars($_POST["nomh"])),
                    'adresse' => trim(htmlspecialchars($_POST["adresse"])),
                    'boitePostale' => trim(htmlspecialchars($_POST["boitePostale"])),
                    'region' => trim(htmlspecialchars($_POST["region"])),
                    'ville' => trim(htmlspecialchars($_POST["ville"]))        
                    );
            }
            require('sfhpages/sfhhopital/form_editer_terminer.php');
            break;

        case 1:
        default:
            // Valeurs par d�faut
            if (empty($_SESSION['formhopital'][NUM_PAGE])) {
                $_SESSION['formhopital'][NUM_PAGE] = array(
                    'idhopital' => $_GET["idhopital"],
                    'pays' => $row["pays"],
                    'nomh' => $row["nomh"],
                    'adresse' => $row["adresse"],
                    'boitePostale' => $row["boitePostale"],
                    'region' => $row["region"],
                    'ville' => $row["ville"]
                        );
                
            } else if (($_SESSION['formhopital'][1]['idhopital'] != $_GET["idhopital"])) {
                $_SESSION['formhopital'][NUM_PAGE] = array(
                    'idhopital' => $_GET["idhopital"],
                    'pays' => $row["pays"],
                    'nomh' => $row["nomh"],
                    'adresse' => $row["adresse"],
                    'boitePostale' => $row["boitePostale"],
                    'region' => $row["region"],
                    'ville' => $row["ville"]
                );
            }
            require('sfhpages/sfhhopital/form_editer_hopital.php');
            break;
    }
}