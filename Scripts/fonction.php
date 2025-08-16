<?php



//fonction pour lister les utilisateurs
function lister_hopital($ent) {
    $rslthopital = $ent->query('select * from hopital') or die(mysqli_error($ent));
    while ($rechopital = mysqli_fetch_assoc($rslthopital)) {
        ?>
        <tr >
            <td><?php print nl2br(htmlspecialchars($rechopital["idhopital"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($rechopital["pays"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($rechopital["nom"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($rechopital["adresse"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($rechopital["boitePostale"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($rechopital["region"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($rechopital["ville"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($rechopital["dateEnreg"])) ?></td>

            <td> <?php if ($rechopital["etat"] == 1) { ?>  <a href='index.php?page=<?php echo base64_encode('sfhpages/sfhhopital/lister_hopital'); ?>' 
                                                                  onclick= update_user_down(<?php echo $rechopital["idhopital"]; ?>)>
                        <span title=" desactiver cet hopital" alt="suppr">  <i style="color: green; "class="glyphicon glyphicon-ok-circle"></i></span>
                    </a>&nbsp;&nbsp;
                <?php } else { ?>    <a href='index.php?page=<?php echo base64_encode('sfhpages/sfhhopital/lister_hopital'); ?>' onclick=update_user_up(<?php echo $rechopital["idhopital"]; ?>)>
                        <span title="Activer cet hopital" alt="update">  <i style="color: red;" class="glyphicon glyphicon-remove-circle"></i></span>
                    </a><?php } ?> 
            <td>



        <center>
            <a href="index.php?page=<?php echo base64_encode('sfhpages/sfhhopital/editer_hopital'); ?>&idhopital=<?php echo $rechopital["idhopital"]; ?>">
                <span title="Modifier cet hopital" alt="editer"><i class="glyphicon glyphicon-edit"></i></span>
            </a>&nbsp;&nbsp;

            <a href='index.php?page=<?php echo base64_encode('sfhpages/sfhhopital/lister_hopital') ?>' onclick= del_hopital(<?php echo $rechopital["idhopital"] ?>)>
                <span title="Supprimer cet hopital" alt="suppr"><i class="glyphicon glyphicon-trash" style=""></i></span>
            </a>&nbsp;&nbsp;
        </center>

        <?php
    }
}

function update_hopital($prod, $ent) {
    if (($prod != NULL) && isset($prod["1"])) {
        $req = $ent->query("select * from hopital where  idhopital='" . $prod["1"]["idhopital"] . "' ") or die(mysqli_error($ent));
        $nb = mysqli_num_rows($req);
        if (($nb > 0)) {
            $rslt = $ent->query("update hopital set pays='" . $prod["1"]["pays"] . "',nom='" . $prod["1"]["nom"] . "',"
                    . "adresse='" . $prod["1"]["adresse"] . "',boitePostale='" . $prod["1"]["boitePostale"] . "',region='" . $prod["1"]["region"] . "',"
                    . "ville='" . $prod["1"]["ville"] . "' where idhopital='" . $prod["1"]["idhopital"] . "'") or die(mysqli_error($ent));
            unset($_SESSION['formhopital']);
            echo "<script language='javascript'>$('div.alerteditbon').show('slow').delay(8000).hide('slow');</script>";
            $pagp = 'sfhpages/sfhhopital/lister_hopital';
            die('<meta http-equiv="refresh" content="3; URL=index.php?page=' . base64_encode($pagp) . '">');
        } else {
            echo "<script language='javascript'>$('div.alertaddregionko').show('slow').delay(8000).hide('slow');</script>";
        }
    }
}


//fonction pour lister les patients
function lister_patient($ent) {
    $rsltuser = $ent->query("select * from utilisateur where role='patient'") or die(mysqli_error($ent));
    while ($recuser = mysqli_fetch_assoc($rsltuser)) {
        ?>
        <tr >
            <td><?php print nl2br(htmlspecialchars($recuser["iduser"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["nom"])) ?></td>
        <!--            <td><?php print nl2br(htmlspecialchars($recuser["prenom"])) ?></td>-->
            <td><?php print nl2br(htmlspecialchars($recuser["email"])) ?></td>
        <!--            <td><?php print nl2br(htmlspecialchars($recuser["sexe"])) ?></td>-->
        <!--            <td><?php print nl2br(htmlspecialchars($recuser["telephone"])) ?></td>-->
        <!--            <td><?php print nl2br(htmlspecialchars($recuser["dateNaissance"])) ?></td>-->
            <td><?php print nl2br(htmlspecialchars($recuser["login"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["password"])) ?></td>
        <!--            <td><?php print nl2br(htmlspecialchars($recuser["pays"])) ?></td>-->

            <td><?php print nl2br(htmlspecialchars($recuser["role"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["dateEnreg"])) ?></td>
       

            <td> <?php if ($recuser["etat"] == 1) { ?>  <a href='inscription.php?page=<?php echo base64_encode('inscriptionpatient/lister_patient'); ?>' 
                                                               onclick= update_user_down(<?php echo $recuser["iduser"]; ?>)>
                        <span title=" desactiver ce patient" alt="suppr">  <i style="color: green; "class="glyphicon glyphicon-ok-circle"></i></span>
                    </a>&nbsp;&nbsp;
                <?php } else { ?>    <a href='inscription.php?page=<?php echo base64_encode('inscriptionpatient/lister_patient'); ?>' onclick=update_user_up(<?php echo $recuser["iduser"]; ?>)>
                        <span title="Activer ce patient" alt="update">  <i style="color: red;" class="glyphicon glyphicon-remove-circle"></i></span>
                    </a><?php } ?> 
            </td>



        <center>
            
            <td>
                <a href='inscription.php?page=<?php echo base64_encode('inscriptionpatient/lister_patient') ?>' onclick= del_utilisateur(<?php echo $recuser["iduser"] ?>)>
                    <span title="Supprimer ce patient" alt="suppr"><i class="fa fa-trash" style=""></i></span>
                </a>&nbsp;&nbsp;
            </td>
                </tr>
        </center>

        <?php
    }
}

//fonction pour ajouter un patient

    function inserer_patient($prod, $ent) {
        $etat = 1;
        if (($prod != NULL) && isset($prod["1"])) {

            $req = $ent->query("select * from utilisateur where login='" . $prod["1"]["login"] . "' or email='" . $prod["1"]["email"] . "'") or die(mysqli_error($ent));
            $nb = mysqli_num_rows($req);
            if (($nb == 0)) {
                $rslta = $ent->query("insert into utilisateur(nom,prenom,email,sexe,telephone,dateNaissance,login,password,pays,role,dateEnreg,etat) "
                        . "values('" . $prod["1"]["nom"] . "','" . $prod["1"]["prenom"] . "','" . $prod["1"]["email"] . "',
                     '" . $prod["1"]["sexe"] . "','" . $prod["1"]["telephone"] . "','" . $prod["1"]["dateNaissance"] . "','" . $prod["1"]["login"] . "','" . $prod["1"]["password"] . "','" . $prod["1"]["pays"] . "','" . $prod["1"]["role"] . "',now(),'" . $etat . "')") or die(mysqli_error($ent));
                echo "<script language='javascript'>$('div.alertaddregionok').show('slow').delay(4000).hide('slow');</script>";
                unset($_SESSION['formpatient']);
                $pagp = 'index1';
                die('<meta http-equiv="refresh" content="3; URL=inscription.php?page=' . base64_encode($pagp) . '">');
            } else {
                echo "<script language='javascript'>$('div.alertaddregionko').show('slow').delay(4000).hide('slow');</script>";
                $pagp = 'inscriptionpatient/ajouter_patient';
                die('<meta http-equiv="refresh" content="3; URL=inscription.php?page=' . base64_encode($pagp) . '">');
            }
        } else {
            echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(4000).hide('slow');</script>";
        }
    }
    
    
function update_patient($prod, $ent) {
    if (($prod != NULL) && isset($prod["1"])) {
        $req = $ent->query("select * from utilisateur where  iduser='" . $prod["1"]["iduser"] . "' ") or die(mysqli_error($ent));
        $nb = mysqli_num_rows($req);
        if (($nb > 0)) {
            $rslt = $ent->query("update utilisateur set nom='" . $prod["1"]["nom"] . "',prenom='" . $prod["1"]["prenom"] . "',"
                    . "email='" . $prod["1"]["email"] . "',sexe='" . $prod["1"]["sexe"] . "',telephone='" . $prod["1"]["telephone"] . "',"
                    . "dateNaissance='" . $prod["1"]["dateNaissance"] . "',login='" . $prod["1"]["login"] . "',password='" . $prod["1"]["password"] . "',pays='" . $prod["1"]["pays"] . "',role='" . $prod["1"]["role"] . "' where iduser='" . $prod["1"]["iduser"] . "'") or die(mysqli_error($ent));
            unset($_SESSION['formpatient']);
            echo "<script language='javascript'>$('div.alerteditbon').show('slow').delay(8000).hide('slow');</script>";
            $pagp = 'sfhpages/sfhmedecin/lister_patient';
            die('<meta http-equiv="refresh" content="3; URL=index.php?page=' . base64_encode($pagp) . '">');
        } else {
            echo "<script language='javascript'>$('div.alertaddregionko').show('slow').delay(8000).hide('slow');</script>";
        }
    }
}


