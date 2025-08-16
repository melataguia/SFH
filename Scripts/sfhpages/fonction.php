<?php

//fonction pour ajouter une region
function inserer_region($prod, $con) {

    if (($prod != NULL) && isset($prod["1"])) {

        $req = $con->query("select * from region where codeR='" . $prod["1"]["code"] . "' or nomR='" . $prod["1"]["region"] . "'") or die(mysqli_error($con));
        $nb = mysqli_num_rows($req);
        if (($nb == 0)) {
            $rslta = $con->query("insert into region(iduser,codeR,dateR,nomR) "
                    . "values('" . $_SESSION["iduser"] . "','" . $prod["1"]["code"] . "',now(),'" . $prod["1"]["region"] . "')") or die(mysqli_error($con));
            echo "<script language='javascript'>$('div.alertaddregionok').show('slow').delay(8000).hide('slow');</script>";
            unset($_SESSION['formregion']);
            $pagp = 'stagetppages/stagetpregion/lister_region';
            die('<meta http-equiv="refresh" content="3; URL=indexadmin.php?page=' . base64_encode($pagp) . '">');
        } else {
            echo "<script language='javascript'>$('div.alertaddregionko').show('slow').delay(8000).hide('slow');</script>";
            $pagp = 'stagetppages/stagetpregion/ajoutregion';
            die('<meta http-equiv="refresh" content="3; URL=indexadmin.php?page=' . base64_encode($pagp) . '">');
        }
    } else {
        echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(8000).hide('slow');</script>";
    }
}

//fonction pour lister les Regions
function lister_region($con) {
    $rsltuser = $con->query('select * from region') or die(mysqli_error($con));
    while ($recuser = mysqli_fetch_assoc($rsltuser)) {
        ?>
        <tr >
            <td><?php print nl2br(htmlspecialchars($recuser["idregion"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["codeR"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["dateR"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["nomR"])) ?></td>
            <td><?php $nb = $con->query("select count(idregion) as nbr from ville where idregion='" . $recuser["idregion"] . "'")or die(mysqli_error_($con));
        $sp = mysqli_fetch_assoc($nb);
        print nl2br(htmlspecialchars($sp["nbr"]));
        ?></td>

            <td>
                <a href="indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpregion/edit_region') ?>&idregion=<?php echo $recuser["idregion"] ?>">
                    <span title="Modifier cette region" alt="editer"><i class="glyphicon glyphicon-edit"></i></span>
                </a>&nbsp;&nbsp;
                <a href="indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpregion/lister_region_ville') ?>&idregion=<?php echo $recuser["idregion"] ?>">
                    <span title="Lister les villes de cette region" alt="region"><i class="glyphicon glyphicon-list-alt"></i></span>
                </a>&nbsp;&nbsp;
                <a href='indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpregion/lister_region') ?>'window.location.reload() onclick=del_region(<?php echo $recuser["idregion"] ?>)>
                   <span title="Supprimer cete region" alt="suppr"><i class="glyphicon glyphicon-cog"></i></span>
                </a>
            </td>
        </tr>
        <?php
    }
}

function update_region($prod, $con) {
    if (($prod != NULL) && isset($prod["1"])) {
        $libp = addslashes($prod["1"]["region"]);
        $req = $con->query("select * from region where codeR='" . $prod["1"]["code"] . "' or nomR='" . $libp . "'") or die(mysqli_error($con));
        $nb = mysqli_num_rows($req);
        if (($nb == 0)) {
            $rslt = $con->query("update region set codeR='" . $prod["1"]["code"] . "', nomR='" . $libp . "' where idregion='" . $prod["1"]["idregion"] . "'") or die(mysqli_error($con));

            unset($_SESSION['formregione']);
            echo "<script language='javascript'>$('div.alerteditbon').show('slow').delay(8000).hide('slow');</script>";
            $pagp = 'stagetppages/stagetpregion/lister_region';
            die('<meta http-equiv="refresh" content="3; URL=indexadmin.php?page=' . base64_encode($pagp) . '">');
        } else {
            echo "<script language='javascript'>$('div.alertaddregionko').show('slow').delay(8000).hide('slow');</script>";
        }
    }
}

//fonction pour ajouter une ville
function inserer_ville($prod, $con) {

    if (($prod != NULL) && isset($prod["1"])) {

        $req = $con->query("select * from ville where nomV='" . $prod["1"]["libv"] . "'") or die(mysqli_error($con));
        $nb = mysqli_num_rows($req);
        if (($nb == 0)) {
            $rslta = $con->query("insert into ville(iduser,idregion,dateV,nomV) "
                    . "values('" . $_SESSION["iduser"] . "','" . $prod["1"]["idregion"] . "',now(),'" . $prod["1"]["libv"] . "')") or die(mysqli_error($con));
            echo "<script language='javascript'>$('div.alertaddregionok').show('slow').delay(4000).hide('slow');</script>";
            unset($_SESSION['formville']);
            $pagp = 'stagetppages/stagetpville/pourajouteruneville/lister_ville';
            die('<meta http-equiv="refresh" content="3; URL=indexadmin.php?page=' . base64_encode($pagp) . '">');
        } else {
            echo "<script language='javascript'>$('div.alertaddregionko').show('slow').delay(8000).hide('slow');</script>";
            $pagp = 'stagetppages/stagetpville/pourajouteruneville/ajouter_ville';
            die('<meta http-equiv="refresh" content="3; URL=indexadmin.php?page=' . base64_encode($pagp) . '">');
        }
    } else {
        echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(8000).hide('slow');</script>";
    }
}

//fonction pour lister les villes
function lister_ville($con) {
    $rsltuser = $con->query('select * from ville inner join region on ville.idregion=region.idregion') or die(mysqli_error($con));
    while ($recuser = mysqli_fetch_assoc($rsltuser)) {
        ?>
        <tr >
            <td><?php print nl2br(htmlspecialchars($recuser["idville"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["nomV"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["nomR"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["dateV"])) ?></td>


            <td>
                <a href="indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpville/pourediteruneville/editer_ville') ?>&idville=<?php echo $recuser["idville"] ?>">
                    <span title="Modifier cette ville" alt="editer"><i class="glyphicon glyphicon-edit"></i></span>
                </a>&nbsp;&nbsp;
        <!--                <a href="indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpville/pourediteruneville/lister_ville') ?>&idville=<?php echo $recuser["idville"] ?>">
                    <span title="Lister les villes de cette region" alt="region"><i class="glyphicon glyphicon-list-alt"></i></span>
                </a>-->
                <a href='indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpville/pourajouteruneville/lister_ville') ?>' onclick=del_ville(<?php echo $recuser["idville"] ?>)>
                    <span title="Supprimer cete ville" alt="suppr"><i class="glyphicon glyphicon-cog" style=""></i></span>
                </a>
            </td>
        </tr>
        <?php
    }
}

//pour modifier une ville
function update_ville($prod, $con) {
    if (($prod != NULL) && isset($prod["1"])) {
        $libv = addslashes($prod["1"]["libv"]);
        $req = $con->query("select * from ville where nomV='" . $libv . "'") or die(mysqli_error($con));

        $nb = mysqli_num_rows($req);
        if (($nb == 0)) {
            $rslt = $con->query("update ville set nomV='" . $libv . "', idregion='" . $prod["1"]["idregion"] . "' "
                    . "where idville='" . $prod["1"]["idville"] . "'") or die(mysqli_error($con));

            unset($_SESSION['formvillee']);
            echo "<script language='javascript'>$('div.alerteditbon').show('slow').delay(8000).hide('slow');</script>";
            $pagp = 'stagetppages/stagetpville/pourajouteruneville/lister_ville';
            die('<meta http-equiv="refresh" content="3; URL=indexadmin.php?page=' . base64_encode($pagp) . '">');
        } else {
            $row = mysqli_fetch_assoc($req);
            if ($row["idville"] == $prod["1"]["idville"]) {
                $rslt = $con->query("update ville set nomV='" . $libv . "', idregion='" . $prod["1"]["idregion"] . "' "
                        . "where idville='" . $prod["1"]["idville"] . "'") or die(mysqli_error($con));

                unset($_SESSION['formvillee']);
                echo "<script language='javascript'>$('div.alerteditbon').show('slow').delay(8000).hide('slow');</script>";
                $pagp = 'stagetppages/stagetpville/pourajouteruneville/lister_ville';
                die('<meta http-equiv="refresh" content="3; URL=indexadmin.php?page=' . base64_encode($pagp) . '">');
            } else {
                echo "<script language='javascript'>$('div.alertaddprdtmauv').show('slow').delay(8000).hide('slow');</script>";
            }
        }
    } else {
        echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(8000).hide('slow');</script>";
    }
}

//fonction pour lister les utilisateurs
function lister_user($con) {
    $rsltuser = $con->query('select * from user') or die(mysqli_error($con));
    while ($recuser = mysqli_fetch_assoc($rsltuser)) {
        ?>
        <tr >
            <td><?php print nl2br(htmlspecialchars($recuser["iduser"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["nom"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["prenom"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["role"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["login"])) ?></td>
            <td> <?php if ($recuser["etat"] == 1) { ?>  <a href='indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpuser/lister_user'); ?>' 
                   onclick=update_user_down(<?php echo $recuser["iduser"]; ?>)>
                    <span title=" desactiver cet utilisateur" alt="suppr">  <i style="color: green; "class="glyphicon glyphicon-ok-circle"></i></span>
                </a>&nbsp;&nbsp; </td>
            <td><?php print nl2br(htmlspecialchars($recuser["dateuser"])) ?></td>
            <td>
        <center>
            <a href="indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpuser/editer_user'); ?>&iduser=<?php echo $recuser["iduser"]; ?>">
                <span title="Modifier cette utilisateur" alt="editer"><i class="glyphicon glyphicon-edit"></i></span>
            </a>&nbsp;&nbsp;
        <?php } else { ?>    <a href='indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpuser/lister_user'); ?>' onclick=update_user_up(<?php echo $recuser["iduser"]; ?>)>
                    <span title="Activer cet utilisateur" alt="update">  <i style="color: red;" class="glyphicon glyphicon-remove-circle"></i></span>
                </a><?php } ?> 

        </center>
        </td>
        </tr>
        <?php
    }
}

//fonction pour ajouter un utisateur
function inserer_user($prod, $con) {
$etat=1;
    if (($prod != NULL) && isset($prod["1"])) {

        $req = $con->query("select * from user where role='" . $prod["1"]["role"] . "' or nom='" . $prod["1"]["nom"] . "'") or die(mysqli_error($con));
        $nb = mysqli_num_rows($req);
        if (($nb == 0)) {
            $rslta = $con->query("insert into user(role,etat,prenom,login,pass,dateuser,nom) "
                    . "values('" . $prod["1"]["role"]. "','" . $etat. "','" . $prod["1"]["prenom"]. "','" . $prod["1"]["login"]. "',"
                    . "'" . $prod["1"]["pass"]. "',now(),'" . $prod["1"]["nom"]. "')") or die(mysqli_error($con));
            echo "<script language='javascript'>$('div.alertaddregionok').show('slow').delay(8000).hide('slow');</script>";
            unset($_SESSION['formuser']);
            $pagp = 'stagetppages/stagetpuser/lister_user';
            die('<meta http-equiv="refresh" content="3; URL=indexadmin.php?page=' . base64_encode($pagp) . '">');
        } else {
            echo "<script language='javascript'>$('div.alertaddregionko').show('slow').delay(8000).hide('slow');</script>";
            $pagp = 'stagetppages/stagetpuser/ajouter_user';
            die('<meta http-equiv="refresh" content="3; URL=indexadmin.php?page=' . base64_encode($pagp) . '">');
        }
    } else {
        echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(8000).hide('slow');</script>";
    }
}

function update_user($prod, $con) {
    if (($prod != NULL) && isset($prod["1"])) {
        $req = $con->query("select * from user where  role='".$prod["1"]["role"]."' or nom='".$prod["1"]["nom"]."'") or die(mysqli_error($con));
        $nb = mysqli_num_rows($req);
        if (($nb == 0)) {
            $rslt = $con->query("update user set role='".$prod["1"]["role"]."',prenom='".$prod["1"]["prenom"]."',"
                    . "login='".$prod["1"]["login"]."',pass='".$prod["1"]["pass"]."',dateuser='".$prod["1"]["dateuser"]."',"
                    . "nom='".$prod["1"]["nom"]."' where iduser='".$prod["1"]["iduser"]."'") or die(mysqli_error($con));
            unset($_SESSION['formusere']);
            echo "<script language='javascript'>$('div.alerteditbon').show('slow').delay(8000).hide('slow');</script>";
            $pagp = 'stagetppages/stagetpuser/lister_user';
            die('<meta http-equiv="refresh" content="3; URL=indexadmin.php?page='. base64_encode($pagp).'">');
        } else {
            echo "<script language='javascript'>$('div.alertaddregionko').show('slow').delay(8000).hide('slow');</script>";
        }
    }
}
