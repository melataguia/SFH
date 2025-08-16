[<?php

//fonction pour lister les utilisateurs
function lister_hopital($ent) {
    $rslthopital = $ent->query('select * from hopital') or die(mysqli_error($ent));
    while ($rechopital = mysqli_fetch_assoc($rslthopital)) {
        ?>
        <tr >
            
            <td><?php print nl2br(htmlspecialchars($rechopital["pays"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($rechopital["nomh"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($rechopital["adresse"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($rechopital["boitePostale"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($rechopital["region"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($rechopital["ville"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($rechopital["dateEnreg"])) ?></td>

            <td> <?php if ($rechopital["etat"] == 1) { ?>  <a href='index.php?page=<?php echo base64_encode('sfhpages/sfhhopital/lister_hopital'); ?>' 
                                                                  onclick= update_hopital_down(<?php echo $rechopital["idhopital"]; ?>)>
                        <span title=" desactiver cet hopital" alt="suppr">  <i style="color: green; "class="glyphicon glyphicon-ok-circle">Actif</i></span>
                    </a>&nbsp;&nbsp;
                <?php } else { ?>    <a href='index.php?page=<?php echo base64_encode('sfhpages/sfhhopital/lister_hopital'); ?>' onclick=update_hopital_up(<?php echo $rechopital["idhopital"]; ?>)>
                        <span title="Activer cet hopital" alt="update">  <i style="color: red;" class="glyphicon glyphicon-remove-circle">Inactif</i></span>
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

//fonction pour lister les hopitaux sur l'inteface du patient
function lister_hopitalp($ent) {
    $rslthopital = $ent->query('select * from hopital') or die(mysqli_error($ent));
    while ($rechopital = mysqli_fetch_assoc($rslthopital)) {
        ?>
        <tr >
            
            <td><?php print nl2br(htmlspecialchars($rechopital["pays"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($rechopital["nomh"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($rechopital["adresse"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($rechopital["boitePostale"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($rechopital["region"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($rechopital["ville"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($rechopital["dateEnreg"])) ?></td>

            <td> <?php if ($rechopital["etat"] == 1) { ?>  
                        <span title=" Hopital Inactif" alt="suppr">  <i style="color: green; "class="glyphicon glyphicon-ok-circle">Actif</i></span>
                    </a>&nbsp;&nbsp;
                <?php } else { ?>   
                        <span title="Hôpital actif" alt="update">  <i style="color: red;" class="glyphicon glyphicon-remove-circle">Inactif</i></span>
                    </a><?php } ?> 
            </td>
        </tr>



       

        <?php
    }
}

//fonction pour ajouter un hopital
function inserer_hopital($prod, $ent) {
    $etat = 1;
    if (($prod != NULL) && isset($prod["1"])) {

        $req = $ent->query("select * from hopital where nomh='" . $prod["1"]["nomh"] . "'") or die(mysqli_error($ent));
        $nb = mysqli_num_rows($req);
        if (($nb == 0)) {
            $rslta = $ent->query("insert into hopital(pays,nomh,adresse,boitePostale,region,ville,dateEnreg,etat) "
                    . "values('" . $prod["1"]["pays"] . "','" . $prod["1"]["nomh"] . "','" . $prod["1"]["adresse"] . "',
                     '" . $prod["1"]["boitePostale"] . "','" . $prod["1"]["region"] . "','" . $prod["1"]["ville"] . "',now(),'" . $etat . "')") or die(mysqli_error($ent));
            echo "<script language='javascript'>$('div.alertaddregionok').show('slow').delay(8000).hide('slow');</script>";
            unset($_SESSION['formhopital']);
            $pagp = 'sfhpages/sfhhopital/lister_hopital';
            die('<meta http-equiv="refresh" content="3; URL=index.php?page=' . base64_encode($pagp) . '">');
        } else {
            echo "<script language='javascript'>$('div.alertaddregionko').show('slow').delay(8000).hide('slow');</script>";
            $pagp = 'sfhpages/sfhhopital/ajouter_hopital';
            die('<meta http-equiv="refresh" content="3; URL=index.php?page=' . base64_encode($pagp) . '">');
        }
    } else {
        echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(8000).hide('slow');</script>";
    }
}

function update_hopital($prod, $ent) { //modifier un hopital
    if (($prod != NULL) && isset($prod["1"])) {
        $req = $ent->query("select * from hopital where  idhopital='" . $prod["1"]["idhopital"] . "' ") or die(mysqli_error($ent));
        $nb = mysqli_num_rows($req);
        if (($nb > 0)) {
            $rslt = $ent->query("update hopital set pays='" . $prod["1"]["pays"] . "',nomh='" . $prod["1"]["nomh"] . "',"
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

//fonction pour lister les medecins
function lister_medecin($ent) {
    $rsltuser = $ent->query("select * from utilisateur where role='medecin'") or die(mysqli_error($ent));
    while ($recuser = mysqli_fetch_assoc($rsltuser)) {
        ?>
        <tr >
            <td><?php print nl2br(htmlspecialchars($recuser["nom"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["prenom"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["email"])) ?></td>
        <!--            <td><?php print nl2br(htmlspecialchars($recuser["sexe"])) ?></td>-->
        <!--            <td><?php print nl2br(htmlspecialchars($recuser["telephone"])) ?></td>-->
        <!--            <td><?php print nl2br(htmlspecialchars($recuser["dateNaissance"])) ?></td>-->
            <td><?php print nl2br(htmlspecialchars($recuser["login"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["password"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["pays"])) ?></td>

            <td><?php print nl2br(htmlspecialchars($recuser["fonction"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["etude"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["anneexperience"])) ?></td>

            <td><?php print nl2br(htmlspecialchars($recuser["dateEnreg"])) ?></td>


            <td> <?php if ($recuser["etat"] == 1) { ?>  <a href='index.php?page=<?php echo base64_encode('sfhpages/sfhmedecin/lister_medecin'); ?>' 
                                                               onclick= update_user_down(<?php echo $recuser["iduser"]; ?>)>
                        <span title=" desactiver ce medecin" alt="suppr">  <i style="color: green; "class="glyphicon glyphicon-ok-circle">Actif</i></span>
                    </a>&nbsp;&nbsp;
                <?php } else { ?>    <a href='index.php?page=<?php echo base64_encode('sfhpages/sfhmedecin/lister_medecin'); ?>' onclick=update_user_up(<?php echo $recuser["iduser"]; ?>)>
                        <span title="Activer ce medecin" alt="update">  <i style="color: red;" class="glyphicon glyphicon-remove-circle">Inactif</i></span>
                    </a><?php } ?> 
            </td>



        <center>
            <td>
                <a href="index.php?page=<?php echo base64_encode('sfhpages/sfhmedecin/editer_medecin'); ?>&iduser=<?php echo $recuser["iduser"]; ?>">
                    <span title="Modifier ce medecin" alt="editer"><i class="fa fa-edit"></i></span>
                </a>&nbsp;&nbsp;

                <a href='index.php?page=<?php echo base64_encode('sfhpages/sfhmedecin/lister_medecin') ?>' onclick= del_utilisateur(<?php echo $recuser["iduser"] ?>)>
                    <span title="Supprimer ce medecin" alt="suppr"><i class="fa fa-trash" style=""></i></span>
                </a>&nbsp;&nbsp;
            </td>
        </tr>
        </center>

        <?php
    }
}

//fonction pour lister les medecins
function lister_medecinp($ent) {
    $rsltuser = $ent->query("select * from utilisateur where role='medecin'") or die(mysqli_error($ent));
    while ($recuser = mysqli_fetch_assoc($rsltuser)) {
        ?>
        <tr >
            
            <td><?php print nl2br(htmlspecialchars($recuser["nom"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["prenom"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["email"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["sexe"])) ?>
        <!--            <td><?php print nl2br(htmlspecialchars($recuser["telephone"])) ?></td>-->
       
            
<td><?php print nl2br(htmlspecialchars($recuser["pays"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["fonction"])) ?></td>

             <td><?php print nl2br(htmlspecialchars($recuser["etude"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["anneexperience"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["dateEnreg"])) ?></td>


            <td> <?php if ($recuser["etat"] == 1) { ?>  
                        <span title=" Médecin désactivé" alt="suppr">  <i style="color: green; "class="glyphicon glyphicon-ok-circle">Actif</i></span>
                    </a>&nbsp;&nbsp;
                <?php } else { ?>    
                        <span title="Médecin actif" alt="update">  <i style="color: red;" class="glyphicon glyphicon-remove-circle">Inactif</i></span>
                    </a><?php } ?> 
            </td>


        </tr>

        <?php
    }
}





//fonction pour ajouter un medecin

function inserer_medecin($prod, $ent) {
    $etat = 1;
    if (($prod != NULL) && isset($prod["1"])) {

        $req = $ent->query("select * from utilisateur where  login='" . $prod["1"]["login"] . "' or email='" . $prod["1"]["email"] . "'") or die(mysqli_error($ent));
        $nb = mysqli_num_rows($req);
        if (($nb == 0)) {
            $rslta = $ent->query("insert into utilisateur(nom,prenom,email,sexe,telephone,dateNaissance,login,password,pays,role,fonction,dateEnreg,etat,anneexperience,etude) "
                    . "values('" . $prod["1"]["nom"] . "','" . $prod["1"]["prenom"] . "','" . $prod["1"]["email"] . "',
                     '" . $prod["1"]["sexe"] . "','" . $prod["1"]["telephone"] . "','" . $prod["1"]["dateNaissance"] . "','" . $prod["1"]["login"] . "','" . $prod["1"]["password"] . "','" . $prod["1"]["pays"] . "','" . $prod["1"]["role"] . "','" . $prod["1"]["fonction"] . "',now(),'" . $etat . "','" . $prod["1"]["anneexperience"] . "','" . $prod["1"]["etude"] . "')") or die(mysqli_error($ent));

            echo "<script language='javascript'>$('div.alertaddregionok').show('slow').delay(4000).hide('slow');</script>";
            unset($_SESSION['formedecin']);
            $pagp = 'sfhpages/sfhmedecin/lister_medecin';
            die('<meta http-equiv="refresh" content="3; URL=index.php?page=' . base64_encode($pagp) . '">');
        } else {
            echo "<script language='javascript'>$('div.alertaddregionko').show('slow').delay(4000).hide('slow');</script>";
            $pagp = 'sfhpages/sfhmedecin/ajouter_medecin';
            die('<meta http-equiv="refresh" content="3; URL=index.php?page=' . base64_encode($pagp) . '">');
        }
    } else {
        echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(4000).hide('slow');</script>";
    }
}

//modifier un medecin par l'administrateur
function update_medecin($prod, $ent) {
    if (($prod != NULL) && isset($prod["1"])) {
        $req = $ent->query("select * from utilisateur where  iduser='" . $prod["1"]["iduser"] . "' ") or die(mysqli_error($ent));
        $nb = mysqli_num_rows($req);
        if (($nb > 0)) {
            $rslt = $ent->query("update utilisateur set nom='" . $prod["1"]["nom"] . "',prenom='" . $prod["1"]["prenom"] . "',"
                    . "email='" . $prod["1"]["email"] . "',sexe='" . $prod["1"]["sexe"] . "',telephone='" . $prod["1"]["telephone"] . "',"
                    . "dateNaissance='" . $prod["1"]["dateNaissance"] . "',login='" . $prod["1"]["login"] . "',password='" . $prod["1"]["password"] . "',pays='" . $prod["1"]["pays"] . "',role='" . $prod["1"]["role"] . "',fonction='" . $prod["1"]["fonction"] . "',etude='" . $prod["1"]["etude"] . "',anneexperience='" . $prod["1"]["anneexperience"] . "', where iduser='" . $prod["1"]["iduser"] . "'") or die(mysqli_error($ent));
            unset($_SESSION['formmedecin']);
            echo "<script language='javascript'>$('div.alerteditbon').show('slow').delay(8000).hide('slow');</script>";
            $pagp = 'sfhpages/sfhmedecin/lister_medecin';
            die('<meta http-equiv="refresh" content="3; URL=index.php?page=' . base64_encode($pagp) . '">');
        } else {
            echo "<script language='javascript'>$('div.alertaddregionko').show('slow').delay(8000).hide('slow');</script>";
        }
    }
}

//fonction pour lister les transferts
function lister_transfert($ent) {
    $rsltuser = $ent->query("select *from medecinhopital inner join utilisateur on medecinhopital.iduser=utilisateur.iduser inner join hopital on medecinhopital.idhopital=hopital.idhopital") or die(mysqli_error($ent));
    while ($recuser = mysqli_fetch_assoc($rsltuser)) {
        ?>
        <tr>
            <td><?php print nl2br(htmlspecialchars($recuser["idhopital"])) ?></td>

            <td><?php print nl2br(htmlspecialchars($recuser["nom"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["prenom"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["fonction"])) ?></td>

            <td><?php print nl2br(htmlspecialchars($recuser["nomh"])) ?></td>
            <td>




        <center>
            
                <a href='index.php?page=<?php echo base64_encode('sfhpages/sfhtransfert/lister_transfert') ?>' onclick= del_transfert(<?php echo $recuser["iduser"] ?>)>
                    <span title="Annuler ce transfert" alt="suppr"><i class="fa fa-trash" style=""></i></span>
                </a>&nbsp;&nbsp;
            </a>&nbsp;&nbsp;


        </center>
        </td>
        </tr>
        <?php
    }
}

//fonction pour lister les transferts sur l'interface 
function lister_transfertp($ent) {
    $rsltuser = $ent->query("select *from medecinhopital inner join utilisateur on medecinhopital.iduser=utilisateur.iduser inner join hopital on medecinhopital.idhopital=hopital.idhopital") or die(mysqli_error($ent));
    while ($recuser = mysqli_fetch_assoc($rsltuser)) {
        ?>
        <tr>
            <td><?php print nl2br(htmlspecialchars($recuser["idhopital"])) ?></td>

            <td><?php print nl2br(htmlspecialchars($recuser["nom"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["prenom"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["fonction"])) ?></td>

            <td><?php print nl2br(htmlspecialchars($recuser["nomh"])) ?></td>
           




        

       
        </tr>
        <?php
    }
}
function inserer_transfert($prod, $ent) {
    $etat = 1;
    if (($prod != NULL) && isset($prod["1"])) {

        $req = $ent->query("select * from medecinhopital where  iduser='" . $prod["1"]["iduser"] . "'") or die(mysqli_error($ent));
        $nb = mysqli_num_rows($req);
        if (($nb == 0)) {
            $rslta = $ent->query("insert into medecinhopital(idhopital,iduser) "
                    . "values('" . $prod["1"]["idhopital"] . "','" . $prod["1"]["iduser"] . "')") or die(mysqli_error($ent));
//            $ent ->query("update utilisateur set etat=0 where iduser='" .$prod["1"]["iduser"]. "'") or die(mysqli_error($ent));
            echo "<script language='javascript'>$('div.alertaddregionok').show('slow').delay(4000).hide('slow');</script>";
            unset($_SESSION['formtransfert']);
            $pagp = 'sfhpages/sfhtransfert/lister_transfert';
            die('<meta http-equiv="refresh" content="3; URL=index.php?page=' . base64_encode($pagp) . '">');
        } else {
            echo "<script language='javascript'>$('div.alertaddregionko').show('slow').delay(4000).hide('slow');</script>";
            $pagp = 'sfhpages/sfhtransfert/ajouter_transfert';
            die('<meta http-equiv="refresh" content="3; URL=index.php?page=' . base64_encode($pagp) . '">');
        }
    } else {
        echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(4000).hide('slow');</script>";
    }
}

function update_transfert($prod, $ent) { //mettre à jour un transfert de medecin
    if (($prod != NULL) && isset($prod["1"])) {
        $req = $ent->query("select * from medecinhopital where  iduser='" . $prod["1"]["iduser"] . "' ") or die(mysqli_error($ent));
        $nb = mysqli_num_rows($req);
        if (($nb > 0)) {
            $rslt = $ent->query("update medecinhopital set idhopital='" . $prod["1"]["idhopital"] . "',iduser='" . $prod["1"]["iduser"] . "' where  iduser='" . $prod["1"]["iduser"] . "' ") or die(mysqli_error($ent));
            unset($_SESSION['formusere']);
            echo "<script language='javascript'>$('div.alerteditbon').show('slow').delay(8000).hide('slow');</script>";
            $pagp = 'sfhpages/sfhtransfert/lister_transfert';
            die('<meta http-equiv="refresh" content="3; URL=index.php?page=' . base64_encode($pagp) . '">');
        } else {
            echo "<script language='javascript'>$('div.alertaddregionko').show('slow').delay(8000).hide('slow');</script>";
        }
    }
}

function lister_patient($ent) { //pour lister les patients dans l'interface admin
    $rsltuser = $ent->query("select * from utilisateur where role='patient'") or die(mysqli_error($ent));
    while ($recuser = mysqli_fetch_assoc($rsltuser)) {
        ?>
        <tr >
            
            <td><?php print nl2br(htmlspecialchars($recuser["nom"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["prenom"])) ?>
            <td><?php print nl2br(htmlspecialchars($recuser["email"])) ?></td>
        <!--            <td><?php print nl2br(htmlspecialchars($recuser["sexe"])) ?></td>-->
            <td><?php print nl2br(htmlspecialchars($recuser["telephone"])) ?>
        <!--            <td><?php print nl2br(htmlspecialchars($recuser["dateNaissance"])) ?></td>-->
            <td><?php print nl2br(htmlspecialchars($recuser["login"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["password"])) ?></td>
        <!--            <td><?php print nl2br(htmlspecialchars($recuser["pays"])) ?></td>-->

                <!--            <td><?php print nl2br(htmlspecialchars($recuser["role"])) ?></td>-->
            <td><?php print nl2br(htmlspecialchars($recuser["dateEnreg"])) ?></td>


            <td> <?php if ($recuser["etat"] == 1) { ?>  <a href='inscription.php?page=<?php echo base64_encode('inscriptionpatient/lister_patient'); ?>' 
                                                               onclick= update_user_down(<?php echo $recuser["iduser"]; ?>)>
                        <span title=" desactiver ce patient" alt="suppr">  <i style="color: green; "class="glyphicon glyphicon-ok-circle">Actif</i></span>
                    </a>&nbsp;&nbsp;
        <?php } else { ?>    <a href='inscription.php?page=<?php echo base64_encode('inscriptionpatient/lister_patient'); ?>' onclick=update_user_up(<?php echo $recuser["iduser"]; ?>)>
                        <span title="Activer ce patient" alt="update">  <i style="color: red;" class="glyphicon glyphicon-remove-circle">Inactif</i></span>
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

function lister_patientm($ent) { // affciher le profil patient pour le patient pour la modification
    $rsltuser = $ent->query("select * from utilisateur where role='patient'") or die(mysqli_error($ent));
    while ($recuser = mysqli_fetch_assoc($rsltuser)) {
        ?>
        <tr >
        <!--            <td><?php print nl2br(htmlspecialchars($recuser["iduser"])) ?></td>-->
            <td><?php print nl2br(htmlspecialchars($recuser["nom"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["prenom"])) ?>
            <td><?php print nl2br(htmlspecialchars($recuser["email"])) ?></td>
        <!--            <td><?php print nl2br(htmlspecialchars($recuser["sexe"])) ?></td>-->
            <td><?php print nl2br(htmlspecialchars($recuser["telephone"])) ?>
        <!--            <td><?php print nl2br(htmlspecialchars($recuser["dateNaissance"])) ?></td>-->
            <td><?php print nl2br(htmlspecialchars($recuser["login"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recuser["password"])) ?></td>
        <!--            <td><?php print nl2br(htmlspecialchars($recuser["pays"])) ?></td>-->

                <!--            <td><?php print nl2br(htmlspecialchars($recuser["role"])) ?></td>-->
            <td><?php print nl2br(htmlspecialchars($recuser["dateEnreg"])) ?></td>


            <td>
        <center>
            <a href="index2.php?page=<?php echo base64_encode('sfhpages/sfhpatient/editer_patient'); ?>&iduser=<?php echo $recuser["iduser"]; ?>">
                <span title="Modifier mon profil" alt="editer"><i class="glyphicon glyphicon-edit"></i></span>
            </a>&nbsp;&nbsp;




        </center>
        </td>
        </tr>

        <?php
    }
}

//modifier un profil patient par le patient
function update_patient($prod, $ent) {
    if (($prod != NULL) && isset($prod["1"])) {
        $req = $ent->query("select * from utilisateur where  iduser='" . $prod["1"]["iduser"] . "' ") or die(mysqli_error($ent));
        $nb = mysqli_num_rows($req);
        if (($nb > 0)) {
            $rslt = $ent->query("update utilisateur set nom='" . $prod["1"]["nom"] . "',prenom='" . $prod["1"]["prenom"] . "',"
                    . "email='" . $prod["1"]["email"] . "',sexe='" . $prod["1"]["sexe"] . "',telephone='" . $prod["1"]["telephone"] . "',"
                    . "dateNaissance='" . $prod["1"]["dateNaissance"] . "',login='" . $prod["1"]["login"] . "',password='" . $prod["1"]["password"] . "',pays='" . $prod["1"]["pays"] . "',role='" . $prod["1"]["role"] . "'  where iduser='" . $prod["1"]["iduser"] . "'") or die(mysqli_error($ent));
            unset($_SESSION['formpatient']);
            echo "<script language='javascript'>$('div.alerteditbon').show('slow').delay(8000).hide('slow');</script>";
            $pagp = 'sfhpages/sfhpatient/lister_patientm';
            die('<meta http-equiv="refresh" content="3; URL=index2.php?page=' . base64_encode($pagp) . '">');
        } else {
            echo "<script language='javascript'>$('div.alertaddregionko').show('slow').delay(8000).hide('slow');</script>";
        }
    }
}

//fonction pour lister le dossier médical
function lister_dm($ent) {
    $rsltdm = $ent->query("select * from dossiermedical inner join utilisateur on dossiermedical.iduser=utilisateur.iduser and utilisateur.iduser='{$_SESSION['iduser']}'") or die(mysqli_error($ent));
    while ($recdm = mysqli_fetch_assoc($rsltdm)) {
        ?>
        <tr>
            
            <td><?php print ($recdm["login"]) ?></td>
        <!--            <td><?php print nl2br(htmlspecialchars($recdm["sexe"])) ?></td>-->
            <td><?php print nl2br(htmlspecialchars($recdm["groupeSanguin"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recdm["facteurRhesus"])) ?></td>
        <!--            <td><?php print nl2br(htmlspecialchars($recdm["age"])) ?></td>-->
        <!--            <td><?php print nl2br(htmlspecialchars($recdm["taille"])) ?></td>-->
            <td><?php print nl2br(htmlspecialchars($recdm["poids"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recdm["allergies"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recdm["maladies"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recdm["plainte"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recdm["diagnostic"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recdm["dateJ"])) ?></td>



        <?php
    }
}

//select * from dossiermedical inner join utilisateur on dossiermedical.iddossierMedical=utilisateur.iduser inner join patient.iddossierMedical=dossiermedical.iddossierMedical
function lister_dmm($ent) {
     $rsltdm = $ent->query("select * from dossiermedical inner join utilisateur on dossiermedical.iduser=utilisateur.iduser") or die(mysqli_error($ent));
    while ($recdm = mysqli_fetch_assoc($rsltdm)) {
        ?>
        <tr >

            <td><?php print nl2br(htmlspecialchars($recdm["login"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recdm["sexe"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recdm["groupeSanguin"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recdm["facteurRhesus"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recdm["age"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recdm["taille"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recdm["poids"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recdm["allergies"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recdm["maladies"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recdm["plainte"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recdm["diagnostic"])) ?></td>

            <td><?php print nl2br(htmlspecialchars($recdm["dateJ"])) ?></td>
            <td>
                <a href="index3.php?page=<?php echo base64_encode('sfhpages/sfhmedecin/editer_dm'); ?>&iddossierMedical=<?php echo $recdm["iddossierMedical"]; ?>">
                    <span title="Faire un diagnostic" alt="editer"><i class="fa fa-edit"></i>Diagnostic</span>
                </a>&nbsp;&nbsp;

            </td>



        <?php
    }
}

//insertion du dossier medical par le patient en attente de diagnostic
function inserer_dm($prod, $ent) {
    $etat = 1;
    if (($prod != NULL) && isset($prod["1"])) {

        $rslta = $ent->query("insert into dossiermedical(iduser,sexe,dateNaissance,age,groupeSanguin,facteurRhesus,taille,poids,preTraitements,allergies,maladies,plainte,dateJ) "
                . "values('" . $_SESSION["iduser"] . "','" . $prod["1"]["sexe"] . "','" . $prod["1"]["dateNaissance"] . "','" . $prod["1"]["age"] . "',
                     '" . $prod["1"]["groupeSanguin"] . "','" . $prod["1"]["facteurRhesus"] . "','" . $prod["1"]["taille"] . "','" . $prod["1"]["poids"] . "','" . $prod["1"]["preTraitements"] . "','" . $prod["1"]["allergies"] . "','" . $prod["1"]["maladies"] . "','" . $prod["1"]["plainte"] . "',now())") or die(mysqli_error($ent));
        echo "<script language='javascript'>$('div.alertaddregionok').show('slow').delay(4000).hide('slow');</script>";
        unset($_SESSION['formdm']);
        $pagp = 'sfhpages/sfhdm/lister_dm';
        die('<meta http-equiv="refresh" content="3; URL=index2.php?page=' . base64_encode($pagp) . '">');
    } else {
        echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(4000).hide('slow');</script>";
    }
}

//update du diagnostic qui devra s'afficher dans l'interface du patient qu s'est plaint
//modifier un medecin par l'administrateur
function update_dm($prod, $ent) {
    if (($prod != NULL) && isset($prod["1"])) {
        $req = $ent->query("select * from dossiermedical where  iddossierMedical='" . $prod["1"]["iddossierMedical"] . "' ") or die(mysqli_error($ent));
        $nb = mysqli_num_rows($req);
        if (($nb > 0)) {
            $rslt = $ent->query("update dossiermedical set diagnostic='" . $prod["1"]["diagnostic"] . "' where iddossierMedical='" . $prod["1"]["iddossierMedical"] . "'") or die(mysqli_error($ent));
            unset($_SESSION['formdm']);
            echo "<script language='javascript'>$('div.alerteditbon').show('slow').delay(8000).hide('slow');</script>";
            $pagp = 'sfhpages/sfhpresc/ajouter_presc';
            die('<meta http-equiv="refresh" content="3; URL=index3.php?page=' . base64_encode($pagp) . '">');
        } else {
            echo "<script language='javascript'>$('div.alertaddregionko').show('slow').delay(8000).hide('slow');</script>";
        }
    }
}

//fonction pour lister les rendez vous sur l'interface du patient
function lister_rdv($ent) {
    $rsltrdv = $ent->query("select * from rendezvous inner join utilisateur on rendezvous.iduser=utilisateur.iduser and utilisateur.iduser='{$_SESSION['iduser']}'") or die(mysqli_error($ent));
    while ($recrdv = mysqli_fetch_assoc($rsltrdv)) {
        ?>
        <tr>
            <td><?php print nl2br(htmlspecialchars($recrdv["idRdv"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recrdv["login"])) ?></td>
            
<!--            <td><?php print nl2br(htmlspecialchars($recrdv["Med_iduser"])) ?></td>-->
            


            <td><?php print nl2br(htmlspecialchars($recrdv["motif"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recrdv["dateRdv"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recrdv["datejour"])) ?></td>
            <td> <?php if ($recrdv["etatr"] == 1) { ?> 
                        <span title=" confirmé par le medecin" alt="suppr">  <i style="color: green; "class="glyphicon glyphicon-ok-circle">Confirmé</i></span>
                    </a>&nbsp;&nbsp;
        <?php } else { ?>                           <span title="Non confirmé" alt="update">  <i style="color: red;" class="glyphicon glyphicon-remove-circle">Non confirmé</i></span>
                    </a><?php } ?> 
            <td>
        <center>
             <a href='index2.php?page=<?php echo base64_encode('sfhpages/sfhrdv/lister_rdv') ?>' onclick= del_rdv(<?php echo $recrdv["idRdv"] ?>)>
                <span title="Supprimer ma demande" alt="suppr"><i class="glyphicon glyphicon-trash" style=""></i></span>
            </a>&nbsp;&nbsp;
        </center>


            </td>
        <?php
    }
}

function lister_rdvm($ent) {
    $rsltrdv = $ent->query("select * from rendezvous inner join utilisateur on rendezvous.iduser=utilisateur.iduser") or die(mysqli_error($ent));
    while ($recrdv = mysqli_fetch_assoc($rsltrdv)) {
        ?>
        <tr>
            <td><?php print nl2br(htmlspecialchars($recrdv["idRdv"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recrdv["login"])) ?></td>
<!--            <td><?php print nl2br(htmlspecialchars($recrdv["Med_iduser"])) ?></td>-->
            



            <td><?php print nl2br(htmlspecialchars($recrdv["dateRdv"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recrdv["datejour"])) ?></td>
            <td> <?php if ($recrdv["etatr"] == 1) { ?>  <a href='index3.php?page=<?php echo base64_encode('sfhpages/sfhmedecin/lister_rdvm'); ?>' 
                                                                  onclick= update_rdv_down(<?php echo $recrdv["idRdv"]; ?>)>
                        <span title=" confirmé par moi" alt="suppr">  <i style="color: green; "class="glyphicon glyphicon-ok-circle">Confirmé</i></span>
                    </a>&nbsp;&nbsp;
        <?php } else { ?>    <a href='index3.php?page=<?php echo base64_encode('sfhpages/sfhmedecin/lister_rdvm'); ?>' onclick=update_rdv_up(<?php echo $recrdv["idRdv"]; ?>)>
                        <span title="Non confirmé" alt="update">  <i style="color: red;" class="glyphicon glyphicon-remove-circle">Non confirmé</i></span>
                    </a><?php } ?> 
        </tr>



        <?php
    }
}
// fonction d'insertion d'un rendez vous
function inserer_rdv($prod, $ent) {
    $etatr = 0;
    if (($prod != NULL) && isset($prod["1"])) {

//        $req = $ent->query("select * from rendezvous where  idRdv='" . $prod["1"]["idRdv"] . "'") or die(mysqli_error($ent));
//        $nb = mysqli_num_rows($req);
//        if (($nb == 0)) {
        $rslta = $ent->query("insert into rendezvous(iduser,dateRdv,motif,etatr,datejour) "
                . "values('" . $_SESSION["iduser"] . "','" . $prod["1"]["dateRdv"] . "','" . $prod["1"]["motif"] . "','" . $prod["1"]["etatr"] . "',now())") or die(mysqli_error($ent));
//            $ent ->query("update utilisateur set etat=0 where iduser='" .$prod["1"]["iduser"]. "'") or die(mysqli_error($ent));
        echo "<script language='javascript'>$('div.alertaddregionok').show('slow').delay(4000).hide('slow');</script>";
        unset($_SESSION['formrdv']);
        $pagp = 'sfhpages/sfhrdv/lister_rdv';
        die('<meta http-equiv="refresh" content="3; URL=index2.php?page=' . base64_encode($pagp) . '">');
//        } else {
//            echo "<script language='javascript'>$('div.alertaddregionko').show('slow').delay(4000).hide('slow');</script>";
//            $pagp = 'sfhpages/sfhrdv/ajouter_rdv';
//            die('<meta http-equiv="refresh" content="3; URL=index2.php?page=' . base64_encode($pagp) . '">');
//        }
    } else {
        echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(4000).hide('slow');</script>";
    }
}

// lister les prescriptions sur l'interface du medecin
function lister_presc($ent) {
    $rsltpresc = $ent->query("select * from prescription inner join utilisateur on prescription.iduser=utilisateur.iduser and utilisateur.iduser='{$_SESSION['iduser']}'") or die(mysqli_error($ent));
    while ($recpresc = mysqli_fetch_assoc($rsltpresc)) {
        ?>
        <tr>
            <td><?php print nl2br(htmlspecialchars($recpresc["idprescription"])) ?></td>
             <td><?php print nl2br(htmlspecialchars($recpresc["login"])) ?></td>
<!--              <td><?php print nl2br(htmlspecialchars($recpresc["iduser"])) ?></td>-->
            
            <td><?php print nl2br(htmlspecialchars($recpresc["genre"])) ?></td>
            
            <td><?php print nl2br(htmlspecialchars($recpresc["libellePrescription"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recpresc["datePresc"])) ?></td>
            
            <td>
        </tr>
        <?php
    }
}

// lister les prescriptions sur l'interface du medecin
function lister_prescp($ent) {
    $rsltpresc = $ent->query("select * from prescription inner join utilisateur on prescription.iduser=utilisateur.iduser") or die(mysqli_error($ent));
    while ($recpresc = mysqli_fetch_assoc($rsltpresc)) {
        ?>
        <tr>
            <td><?php print nl2br(htmlspecialchars($recpresc["idprescription"])) ?></td>
             <td><?php print nl2br(htmlspecialchars($recpresc["login"])) ?></td>
              
            
            <td><?php print nl2br(htmlspecialchars($recpresc["genre"])) ?></td>
            
            <td><?php print nl2br(htmlspecialchars($recpresc["libellePrescription"])) ?></td>
            <td><?php print nl2br(htmlspecialchars($recpresc["datePresc"])) ?></td>
            
            
        </tr>
        <?php
    }
}
//fonction d'insertion d'une prescription par le docteur
function inserer_presc($prod, $ent) {
    $etatr = 0;
    if (($prod != NULL) && isset($prod["1"])) {

//        $req = $ent->query("select * from rendezvous where  idRdv='" . $prod["1"]["idRdv"] . "'") or die(mysqli_error($ent));
//        $nb = mysqli_num_rows($req);
//        if (($nb == 0)) {
        $rslta = $ent->query("insert into prescription(iduser,genre,libellePrescription,datePresc) "
                . "values('" . $_SESSION["iduser"] . "','" . $prod["1"]["genre"] . "','" . $prod["1"]["libellePrescription"] . "',now())") or die(mysqli_error($ent));
//            $ent ->query("update utilisateur set etat=0 where iduser='" .$prod["1"]["iduser"]. "'") or die(mysqli_error($ent));
        echo "<script language='javascript'>$('div.alertaddregionok').show('slow').delay(4000).hide('slow');</script>";
        unset($_SESSION['formpresc']);
        $pagp = 'sfhpages/sfhpresc/lister_presc';
        die('<meta http-equiv="refresh" content="3; URL=index3.php?page=' . base64_encode($pagp) . '">');
//        } else {
//            echo "<script language='javascript'>$('div.alertaddregionko').show('slow').delay(4000).hide('slow');</script>";
//            $pagp = 'sfhpages/sfhrdv/ajouter_rdv';
//            die('<meta http-equiv="refresh" content="3; URL=index2.php?page=' . base64_encode($pagp) . '">');
//        }
    } else {
        echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(4000).hide('slow');</script>";
    }
}


//fonction pour ajouter un hopital
function inserer_queries($prod, $ent) {
    $etat = 1;
    if (($prod != NULL) && isset($prod["1"])) {

         //$req = $ent->query("select * from utilisateur where  login='" . $prod["1"]["login"] . "' or email='" . $prod["1"]["email"] . "'") or die(mysqli_error($ent));
        //$nb = mysqli_num_rows($req);
        if (($nb == 0)) {
            $rslta = $ent->query("insert into chatbot(queries,replies) "
                    . "values('" . $prod["1"]["queries"] . "','" . $prod["1"]["replies"] . "')") or die(mysqli_error($ent));
            echo "<script language='javascript'>$('div.alertaddregionok').show('slow').delay(8000).hide('slow');</script>";
            unset($_SESSION['formmedecin']);
            $pagp = 'sfhpages/charbot admin/bot1';
            die('<meta http-equiv="refresh" content="3; URL=index.php?page=' . base64_encode($pagp) . '">');
        } else {
            echo "<script language='javascript'>$('div.alertaddregionko').show('slow').delay(8000).hide('slow');</script>";
            $pagp = 'sfhpages/charbot admin/bd';
            die('<meta http-equiv="refresh" content="3; URL=index.php?page=' . base64_encode($pagp) . '">');
        }
    } else {
        echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(8000).hide('slow');</script>";
    }
}



?>