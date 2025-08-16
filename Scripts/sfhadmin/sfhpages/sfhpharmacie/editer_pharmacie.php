<?php

if (isset($_REQUEST["iduser"])) {
    $id = $_REQUEST["iduser"];
    $rslt = $ent->query("select * from utilisateur where iduser='" . $id . "'") or die(mysqli_error($ent));
    $row = mysqli_fetch_assoc($rslt);
// R�cup�ration du num�ro de l'�tape en cours
    if (empty($_GET['pagecom']) or ! is_numeric($_GET['pagecom'])) {
        define('NUM_PAGE', 1);
    } else {
        // En situation r�elle, il faudrait v�rifier l'existence de cette page
        define('NUM_PAGE', intval($_GET['pagecom']));
    }

// D�claration de la variable de session
    if (empty($_SESSION['formmedecin'])) {
        $_SESSION['formmedecin'] = array();
    }

    if (empty($_SESSION['formmedecin'])) {
        $_SESSION['formmedecin'] = array();
        $_SESSION['formmedecin'][1] = array(
            'iduser' => $_GET["iduser"],
            'nom' => $row["nom"],
            'prenom' => $row["prenom"],
            'email' => $row["email"],
            'sexe' => $row["sexe"],
            'telephone' => $row["telephone"],
            'dateNaissance' => $row["dateNaissance"],
            'login' => $row["login"],
            'password' => $row["password"],
            'pays' => $row["pays"],
            'role' => $row["role"],
            'fonction' => $row["fonction"],
        );
    }


    switch (NUM_PAGE) {

        case 2:

            // R�cup�ration des informations du formulaire pr�c�dent
            if (!empty($_POST)) {

                $_SESSION['formmedecin'][NUM_PAGE - 1] = array(
                    'iduser' => $_REQUEST["iduser"],
//                    'idhopital' => $_REQUEST["idhopital"],
                    'nom' => trim(htmlspecialchars($_POST["nom"])),
                    'prenom' => trim(htmlspecialchars($_POST["prenom"])),
                    'email' => trim(htmlspecialchars($_POST["email"])),
                    'sexe' => trim(htmlspecialchars($_POST["sexe"])),
                    'telephone' => trim(htmlspecialchars($_POST["telephone"])),
                    'dateNaissance' => trim(htmlspecialchars($_POST["dateNaissance"])),
                    'login' => trim(htmlspecialchars($_POST["login"])),
                    'password' => sha1(htmlspecialchars($_POST["password"])),
                    'pays' => trim(htmlspecialchars($_POST["pays"])),
                    'role' => trim(htmlspecialchars($_POST["role"])),
                    'fonction' => trim(htmlspecialchars($_POST["fonction"]))
                );
            }
            require('sfhpages/sfhmedecin/form_editer_terminer.php');
            break;

        case 1:
        default:
            // Valeurs par d�faut
            if (empty($_SESSION['formmedecin'][NUM_PAGE])) {
                $_SESSION['formmedecin'][NUM_PAGE] = array(
                    'iduser' => $_GET["iduser"],
//                    'idhopital' => $_GET["idhopital"],
                    'nom' => $row["nom"],
                    'prenom' => $row["prenom"],
                    'email' => $row["email"],
                    'sexe' => $row["sexe"],
                    'telephone' => $row["telephone"],
                    'dateNaissance' => $row["dateNaissance"],
                    'login' => $row["login"],
                    'password' => $row["password"],
                    'pays' => $row["pays"],
                    'role' => $row["role"],
                    'fonction' => $row["fonction"]
                );
            } else if (($_SESSION['formmedecin'][1]['iduser'] != $_GET["iduser"])) {
                $_SESSION['formmedecin'][NUM_PAGE] = array(
                    'iduser' => $_GET["iduser"],
//                    'idhopital' => $row["idhopital"],
                    'nom' => $row["nom"],
                    'prenom' => $row["prenom"],
                    'email' => $row["email"],
                    'sexe' => $row["sexe"],
                    'telephone' => $row["telephone"],
                    'dateNaissance' => $row["dateNaissance"],
                    'login' => $row["login"],
                    'password' => $row["password"],
                    'pays' => $row["pays"],
                    'role' => $row["role"],
                    'fonction' => $row["fonction"]
                );
            }
            require('sfhpages/sfhmedecin/form_editer_medecin.php');
            break;
    }
}