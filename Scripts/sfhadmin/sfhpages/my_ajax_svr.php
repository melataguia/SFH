<?php

@include("../connexion.php");
//@include("function.php");
//@include("my_lib.php");
//-----les suppressions-----

//pour l'hopital
//if (isset($_POST["ifho"])) {
//    $id = trim($_POST["ifho"]);
//
//    $ent->query("delete from hopital where idhopital='".$id."'") or die(mysqli_error($ent));
//
//    echo "suppression terminée";
//}
// pour le medecin
//if (isset($_POST["ifus"])) {
//    $id = trim($_POST["ifus"]);
//
//    $ent->query("delete from utilisateur where iduser='".$id."'") or die(mysqli_error($ent));
//
//    echo "suppression terminée";
//}
//
//if (isset($_POST["ifvil"])) {
//    $id = trim($_POST["ifvil"]);
//
//    $ent->query("delete from ville where idville='".$id."'") or die(mysqli_error($ent));
//
//    echo "suppression terminée";
//}
// pour l'annulation du Rdv
if (isset($_POST["ifRdvdown"])) {
    $id = trim($_POST["ifRdvdown"]);
   
   $ent->query("update rendezvous set etatr=0 where  idRdv='".$id ."'") or die(mysqli_error($ent));
    echo "Demande de Rendez-vous Annuler";
    
    
}
// pour la validation du rendez vous
if (isset($_POST["ifRdvup"])) {
    $id = trim($_POST["ifRdvup"]);
    $ent->query("update rendezvous set etatr=1 where  idRdv='".$id ."'") or die(mysqli_error($ent));
    echo "Demande de rendez vous validée";
}
//pour la suppression du rdv
if (isset($_POST["ifRdv"])) {
    $id = trim($_POST["ifRdv"]);

    $ent->query("delete from rendezvous where idRdv='".$id ."'") or die(mysqli_error($ent));

    echo "suppression terminée";
}



if (isset($_POST["ifhopitaldown"])) {
    $id = trim($_POST["ifhopitaldown"]);
   
   $ent->query("update hopital set etat=0 where  idhopital='".$id ."'") or die(mysqli_error($ent));
    echo "activation terminée";
    
    
}
// pour le medecin
if (isset($_POST["ifuserdown"])) {
    $id = trim($_POST["ifuserdown"]);
   
   $ent->query("update utilisateur set etat=0 where  iduser='".$id ."'") or die(mysqli_error($ent));
    echo "activation terminée";
    
    
}

//pour l'hopital
if (isset($_POST["ifhopitalup"])) {
    $id = trim($_POST["ifhopitalup"]);
    $ent->query("update hopital set etat=1 where  idhopital='".$id ."'") or die(mysqli_error($ent));
    echo "activation terminée";
}
//pour le medecin
if (isset($_POST["ifuserup"])) {
    $id = trim($_POST["ifuserup"]);
    $ent->query("update utilisateur set etat=1 where  iduser='".$id ."'") or die(mysqli_error($ent));
    echo "activation terminée";
}



//pour l'hopital

if (isset($_POST["ifhopital"])) {
    $id = trim($_POST["ifhopital"]);

    $ent->query("delete from hopital where idhopital='".$id ."'") or die(mysqli_error($ent));

    echo "suppression terminée";
}

//pour le medecin
if (isset($_POST["ifuser"])) {
    $id = trim($_POST["ifuser"]);

    $ent->query("delete from utilisateur where iduser='".$id ."'") or die(mysqli_error($ent));

    echo "suppression terminée";
}


//pour le transfert
if (isset($_POST["ifuser"])) {
    $id = trim($_POST["ifuser"]);
    $ent->query("delete from  medecinhopital  where iduser='".$id ."'");


    echo "suppression terminée";
}

?>