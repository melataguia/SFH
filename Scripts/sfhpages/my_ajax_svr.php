<?php

@include("../stagetpconnexion/bd.php");
//@include("function.php");
//@include("my_lib.php");
//-----les suppressions-----

if (isset($_POST["ifreg"])) {
    $id = trim($_POST["ifreg"]);

    $con->query("delete from region where idregion='".$id."'") or die(mysqli_error($con));

    echo "suppression terminée";
}

if (isset($_POST["ifvil"])) {
    $id = trim($_POST["ifvil"]);

    $con->query("delete from ville where idville='".$id."'") or die(mysqli_error($con));

    echo "suppression terminée";
}

if (isset($_POST["ifuserdown"])) {
    $id = trim($_POST["ifuserdown"]);
    $con->query("update user set etat=0 where  iduser='".$id."'") or die(mysqli_error($con));
    echo "desactivation terminée";
}


if (isset($_POST["ifuserup"])) {
    $id = trim($_POST["ifuserup"]);
    $con->query("update user set etat=1 where  iduser='".$id."'") or die(mysqli_error($con));
    echo "activation terminée";
}




if (isset($_POST["ifvil"])) {
    $id = trim($_POST["ifvil"]);

    $con->query("delete from ville where idville='".$id."'") or die(mysqli_error($con));

    echo "suppression terminée";
}
?>