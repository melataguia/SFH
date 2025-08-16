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

            <td>
                <a href="indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpregion/edit_region') ?>&idregion=<?php echo $recuser["idregion"] ?>">
                    <span title="Modifier cette region" alt="editer"><i class="glyphicon glyphicon-edit"></i></span>
                </a>&nbsp;&nbsp;
                   <span title="Lister les villes de cette region" alt="region"><i class="glyphicon glyphicon-list-alt"></i></span>
            </a>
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
                    . "values('" . $_SESSION["iduser"] . "','" . $prod["1"]["paysv"] . "',now(),'" . $prod["1"]["libv"] . "')") or die(mysqli_error($con));
            echo "<script language='javascript'>$('div.alertaddregionok').show('slow').delay(4000).hide('slow');</script>";
            unset($_SESSION['formville']);
            $pagp = 'stagetppages/stagetpville/lister_ville';
            die('<meta http-equiv="refresh" content="3; URL=indexadmin.php?page=' . base64_encode($pagp) . '">');
        } else {
            echo "<script language='javascript'>$('div.alertaddregionko').show('slow').delay(8000).hide('slow');</script>";
            $pagp = 'stagetppages/stagetpville/ajouter_ville';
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
                <a href="indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpville/edit_ville') ?>&idville=<?php echo $recuser["idville"] ?>">
                    <span title="Modifier cette region" alt="editer"><i class="glyphicon glyphicon-edit"></i></span>
                </a>&nbsp;&nbsp;
                   <span title="Lister les villes de cette region" alt="region"><i class="glyphicon glyphicon-list-alt"></i></span>
            </a>
            <a href='indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpville/lister_ville') ?>'window.location.reload() onclick=del_region(<?php echo $recuser["idville"] ?>)>
                <span title="Supprimer cette ville" alt="suppr"><i class="glyphicon glyphicon-cog"></i></span>
            </a>
        </td>
        </tr>
        <?php
    }
}
//
//function update_region($prod, $con) {
//    if (($prod != NULL) && isset($prod["1"])) {
//        $libp = addslashes($prod["1"]["region"]);
//        $req = $con->query("select * from region where codeR='" . $prod["1"]["code"] . "' or nomR='" . $libp . "'") or die(mysqli_error($con));
//        $nb = mysqli_num_rows($req);
//        if (($nb == 0)) {
//            $rslt = $con->query("update region set codeR='" . $prod["1"]["code"] . "', nomR='" . $libp . "' where idregion='" . $prod["1"]["idregion"] . "'") or die(mysqli_error($con));
//
//            unset($_SESSION['formregione']);
//            echo "<script language='javascript'>$('div.alerteditbon').show('slow').delay(8000).hide('slow');</script>";
//            $pagp = 'stagetppages/stagetpregion/lister_region';
//            die('<meta http-equiv="refresh" content="3; URL=indexadmin.php?page=' . base64_encode($pagp) . '">');
//        } else {
//            echo "<script language='javascript'>$('div.alertaddregionko').show('slow').delay(8000).hide('slow');</script>";
//        }
//    }
//}
