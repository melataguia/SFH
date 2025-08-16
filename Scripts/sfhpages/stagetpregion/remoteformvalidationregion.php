<?php

// This is a sample PHP script which demonstrates the 'remote' validator
// To make it work, point the web server to root Bootstrap Validate directory
// and open the remote.html file:


header('Content-type: application/json');


//sleep(5);
include('../../stagetpconnexion/bd.php');

//initialise la validation a true au départ car il n'apas ereur
$valid = true;

//récupère le region de la base de données
$rsltpay = $con->query("SELECT * FROM region ") or die(mysqli_error($con));
//initialise le tableau et le compteurs des regions
$regions = array();
$i = 0;
//charge les regions dans le tableau
while ($rowpay = mysqli_fetch_array($rsltpay)) {
    $regions[$i]["id"] = $rowpay["idregion"];
    $regions[$i]["code"] = $rowpay["codeR"];
    $regions[$i]["region"] = $rowpay["nomR"];
    $i = $i + 1;
}
//lors de l'ajout
if (isset($_POST['code'])) {//si on saisie le code
    $code = $_POST['code'];
    foreach ($regions as $k => $v) { //parcours le tableau
        if ($code == $regions[$k]["code"]) { //si le code saisie correspond à un code du tableau
            $valid = false; //alors le champs ne peut pas etre validé donc la variable passe à false
            break;//et on force l'arret
        }
    }
} else if (isset($_POST['region'])) {//vérifier si le nom n'existe pas déjà dans la base de données
    $code = $_POST['region'];
    foreach ($regions as $k => $v) {
        if ($code == $regions[$k]["region"]) {
            $valid = false;
            break;
        }
    }
}

//lors de la modification
if (isset($_POST['codee'])) {
    $code = $_POST['codee'];
    $id = $_POST['idregion'];
    foreach ($regions as $k => $v) {
        if ($code == $regions[$k]["code"]) {
            if ($id != $regions[$k]["id"]) {// dans la modification quand le code est trouvé, il faut encore vérifier si ce n'est pas la ligne d'enregistrement qu'on modifie
                $valid = false;
                break;
            }
        }
    }
} else if (isset($_POST['regione'])) {
    $code = $_POST['regione'];
    $id = $_POST['idregion'];
    foreach ($regions as $k => $v) {
        if ($code == $regions[$k]["region"]) {
            if ($id != $regions[$k]["id"]) {
                $valid = false;
                break;
            }
        }
    }
}


echo json_encode(array(
    'valid' => $valid,
));
