<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>HEALTH CENTRE</title>
        <meta name="description" content="Free Bootstrap Theme by BootstrapMade.com">
        <meta name="keywords" content="free bootstrap themes,  free bootstrap, free website ">

        <!--  pour la validation des formulaires -->
        <link rel="stylesheet" href="sfhadmin/sfhplugins/bootstrapvalidator/css/bootstrapValidator.min.css">
        <link rel="stylesheet" href="sfhadmin/sfhplugins/bootstrapvalidator/css/bootstrapValidator.css">  
        <script src="sfhadmin/js/jquery-2.0.3.min.js"></script>

        <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Open+Sans|Raleway|Candal">
        <link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
        <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">


        <script src="css/bootstrap.min.js"></script>
        <script src="css/holfder.js"></script>
    </head>
    <?php
    ?>  
    <body>

        <?php
        /* page: inscription.php */

//connexion à la base de données:
        $ent = array();
        $ent['host'] = "localhost";
        $ent['user'] = "root";
        $ent['pass'] = "";
        $ent['db'] = "sfhm";
        $mysqli = mysqli_connect($ent['host'], $ent['user'], $ent['pass'], $ent['db']);
        if (!$mysqli) {
            echo "Connexion non établie.";
            exit;
        }

//création automatique de la table utilisateur, une fois créée, vous pouvez supprimer les lignes de code suivantes:
        /* echo mysqli_query($mysqli,"CREATE TABLE IF NOT EXISTS `".$ent['db']."`.`utilisateur` ( `id` INT NOT NULL AUTO_INCREMENT , `login` VARCHAR(25) NOT NULL , `password` CHAR(32) NOT NULL , PRIMARY KEY (`id`)) ENGINE = MyISAM;")?"Table utilisateur créée avec succès, vous pouvez maintenant supprimer la ligne ". __LINE__ ." de votre fichier ". __FILE__ ."!":"Erreur création table utilisateur: ".mysqli_error($mysqli); */
//la table est créée avec les paramètres suivants:
//champ "id": en auto increment pour un id unique, peux vous servir pour une identification future
//champ "login": en varchar de 0 à 25 caractères
//champ "password": en char fixe de 32 caractères, soit la longueur de la fonction md5()
//fin création automatique
//par défaut, on affiche le formulaire (quand il validera le formulaire sans erreur avec l'inscription validée, on l'affichera plus)
        $AfficherFormulaire = 1;
//traitement du formulaire:
//        $etat = 1;
        if (isset($_POST['go'])) {//l'utilisateur à cliqué sur "S'inscrire", on demande donc si les champs sont défini avec "isset"
            if (empty($_POST['login'])) {//le champ login est vide, on arrête l'exécution du script et on affiche un message d'erreur
                echo "<script>alert('Le champ login est vide.')</script>";
            } elseif (!preg_match("#^[a-z]+$#", $_POST['login'])) {//le champ login est renseigné mais ne convient pas au format qu'on souhaite qu'il soit, soit: que des lettres minuscule + des chiffres (je préfère personnellement enregistrer le login de mes utilisateur en minuscule afin de ne pas avoir deux login identique mais différents comme par exemple: Admin et admin)
                echo "<script>alert('Le login doit être renseigné en lettres minuscules sans accents, sans caractères spéciaux.')</script>";
            } elseif (strlen($_POST['login']) > 25) {//le login est trop long, il dépasse 25 caractères
                echo "Le login est trop long, il dépasse 25 caractères.";
            }elseif (empty($_POST['nom'])) {//le champ nom est vide
                echo "<script>alert('Le champ nom est vide.')</script>";
            }elseif (!preg_match("#^[a-z]+$#", $_POST['nom'])) {//le champ nom est renseigné mais ne convient pas au format qu'on souhaite qu'il soit, soit: que des lettres minuscule + des chiffres (je préfère personnellement enregistrer le login de mes utilisateur en minuscule afin de ne pas avoir deux login identique mais différents comme par exemple: Admin et admin)
                echo "<script>alert('Le nom doit être renseigné en lettres minuscules sans accents, sans caractères spéciaux.')</script>";
            }  
            elseif (empty($_POST['prenom'])) {//le champ prenom est vide
                echo "<script>alert('Le champ prenom est vide.')</script>";
            }elseif (!preg_match("#^[a-z]+$#", $_POST['prenom'])) {//le champ prenom est renseigné mais ne convient pas au format qu'on souhaite qu'il soit, soit: que des lettres minuscule + des chiffres (je préfère personnellement enregistrer le login de mes utilisateur en minuscule afin de ne pas avoir deux login identique mais différents comme par exemple: Admin et admin)
                echo "<script>alert('Le prenom doit être renseigné en lettres minuscules sans accents, sans caractères spéciaux, peut-etre constitue de chiffres mais pas en totalite')</script>";
            }  
            
            elseif (empty($_POST['password'])) {//le champ mot de passe est vide
                echo "Le champ Mot de passe est vide.";
            } elseif (
                    mysqli_num_rows(mysqli_query($mysqli, "SELECT * FROM utilisateur WHERE email='" . $_POST['email'] . "'")) == 1) {//on vérifie que ce login n'est pas déjà utilisé par un autre membre
                echo "Cette adresse email est déjà utilisée veuillez réessayer avec une autre adresse email";
            } else {
                //toutes les vérifications sont faites, on passe à l'enregistrement dans la base de données:
                //Bien évidement il s'agit là d'un script simplifié au maximum, libre à vous de rajouter des conditions avant l'enregistrement comme la longueur minimum du mot de passe par exemple
                if (!mysqli_query($mysqli, "INSERT INTO utilisateur SET nom='" . $_POST['nom'] . "',prenom='" . $_POST['prenom'] . "',email='" . $_POST['email'] . "',sexe='" . $_POST['sexe'] . "',telephone='" . $_POST['telephone'] . "',fonction='" . $_POST['fonction'] . "',login='" . $_POST['login'] . "',password='" . sha1($_POST['password']) . "',pays='" . $_POST['pays'] . "', dateNaissance='" . $_POST['dateNaissance'] . "',role='" . $_POST['role'] . "' ")) {//on crypte le mot de passe avec la fonction propre à PHP: md5()
                    echo "Une erreur s'est produite: " . mysqli_error($mysqli); //je conseille de ne pas afficher les erreurs aux visiteurs mais de l'enregistrer dans un fichier log
                } else {
                       echo"<script language='javascript'>alert('Vous êtes désormais un patient de HEALTH CENTRE, Bonne guerison !')</script>";
//                        header('location:index1.php');
//                    echo "Vous êtes inscrit avec succès!";
                    //on affiche plus le formulaire
                    
                 
                }
//                  header('location:index1.php');
                
            }
        }
        if ($AfficherFormulaire == 1) {
            ?>
            <!-- 
            Les balises <form> sert à dire que c'est un formulaire
            on lui demande de faire fonctionner la page inscription.php une fois le bouton "S'inscrire" cliqué
            on lui dit également que c'est un formulaire de type "POST"
              
            Les balises <input> sont les champs de formulaire
            type="text" sera du texte
            type="password" sera des petits points noir (texte caché)
            type="submit" sera un bouton pour valider le formulaire
            name="nom de l'input" sert à le reconnaitre une fois le bouton submit cliqué, pour le code PHP
            -->
            <div class="row">
                <div class="col-sm-12">
                    <h4 class="page-header text-center"><pre>FORMULAIRE D'INSCRIPTION HEALTH CENTRE</pre></h4>
                    <center>
                        <form method="post" action="inscription.php">

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group" style="margin-left:10px;">
                                        <label class="control-label" id="nom">Nom <span style="color: red">*</span></label>
                                        <div class="inputGroupContainer">
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                                <input id="username" type="text" name="nom" class="form-control" required="">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group" style="margin-left:10px;">
                                        <label class="control-label">Prenom <span style="color: red">*</span></label>
                                        <div class="inputGroupContainer">
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                                <input id="prenom" type="text" name="prenom" class="form-control" required="">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group" style="margin-left:15px;">
                                        <label class="control-label">Email<span style="color: red">*</span></label>
                                        <div class="inputGroupContainer">
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                                <input id="email" type="email" name="email" class="form-control" required="">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group" style="margin-left:15px;">
                                        <label class="control-label">Sexe <span style="color: red">*</span></label>
                                        <div class="inputGroupContainer">
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                                <select id="sexe" name='sexe' class='form-control' required="">
                                                    <option value="" selected="selected">Quel est votre sexe-</option>
                                                    <option value='Masculin'>Masculin</option>
                                                    <option value='Feminin'>Feminin</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group" style="margin-left:15px;">
                                        <label class="control-label">Telephone <span style="color: red">*</span></label>
                                        <div class="inputGroupContainer">
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                                <input type="text" id="telephone" name="telephone" class="form-control" required="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group" style="margin-left:15px;">
                                        <label class="control-label">Fonction <span style="color: red">*</span></label>
                                        <div class="inputGroupContainer">
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                                <select id="fonction" name='fonction'class='form-control' required="">
                                                    <option value='Patient'>Patient</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-group" style="margin-left:15px;">
                                        <label class="control-label">Login <span style="color: red">*</span></label>
                                        <div class="inputGroupContainer">
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                                <input type="text" id="login" name="login" class="form-control" >
                                            </div>
                                        </div>
                                    </div>


                                    <div class="form-group" style="margin-left:15px;">
                                        <label class="control-label">Mot de passe <span style="color: red">*</span></label>
                                        <div class="inputGroupContainer">
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                                <input type="password" id="password" name="password"class="form-control"required="">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group" style="margin-left:15px;">
                                        <label class="control-label">Pays <span style="color: red">*</span></label>
                                        <div class="inputGroupContainer">
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                                <input type="text" name="pays" id="pays" class="form-control" required="">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group" style="margin-left:15px;">
                                        <label class="control-label">Date de Naissance <span style="color: red">*</span></label>
                                        <div class="inputGroupContainer">
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                                <input  id="date" type="date" name="dateNaissance" class="form-control"required="">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group" style="margin-left:15px;">
                                        <label class="control-label">Rôle <span style="color: red">*</span></label>
                                        <div class="inputGroupContainer">
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                                <select id="role" name='role'class='form-control' required="">
                                                    <option value='patient'>patient</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    
                                </div>




                                <div class="row">
                                    <div class="col-sm-6">

                                        <b style="color: red">Champs Obligatoires *</b>
                                    </div><br>
                                    <div class="col-sm-6">
                                        <button type="submit" id="submit"  name="go" class="btn btn-success"><i class="fa fa-check"></i> S'inscrire</button>
                                        <button type="reset" class="btn btn-danger"><i class="fa fa-remove"></i> Annuler</button>
                                        <a href="javascript:history.go(-1)" class="btn btn-warning"><i class="fa fa-backward"></i> Quitter</a>
                                    </div>
                                </div>
                                </center>

                        </form>
                    </center>
                    <?php
                }
                ?>
                <section id="main-content">
                    <section class="wrapper">
                        <div class="col-sm-12" style=";">
                            <div class="alert alert-block alert-success alertaddregionok" style="display:none">
                                Vous êtes désormais un patient de HEALTH CENTRE Bravo !
                            </div>
                            <div class="alert alert-block alert-danger alertaddregionko" style="display:none">
                                redondence veuillez v&eacute;rifier vos informations !
                            </div>
                            <div class="alert alert-block alert-success alertaddbon" style="display:none">
                                Enregistrement ok !
                            </div>
                            <div class="alert alert-block alert-danger alertaddprdtmauv" style="display:none">
                                Cette d&eacute;signation existe d&eacute;j&agrave; !
                            </div>
                            <div class="alert alert-block alert-success alerteditbon" style="display:none">
                                Mise a jour OK !
                            </div>
                            <div class="alert alert-block alert-danger alertaddcatmauv" style="display:none">
                                Ce code ou ce libelle existe d&eacute;j&agrave; !
                            </div>
                            <div class="alert alert-block alert-warning alertidentinco" style="display:none">
                                Identifiants Incorrectes !
                            </div>
                            <div class="alert alert-block alert-danger alertpageintrouv" style="display:none">
                                Pages Introuvable !
                            </div>
                            <div class="alert alert-block alert-danger alertadddejacon" style="display:none">
                                Connecte !
                            </div>
                            <div class="alert alert-block alert-danger alertaddregion" style="display:none">
                                Objet non existant en session !
                            </div>
                            <div class="alert alert-block alert-success alertmodifbon" style="display:none">
                                Mise a jour OK !
                            </div>
                            <div class="alert alert-block alert-danger alertaddnull" style="display:none">
                                Le formulaire est vide !
                            </div>
                            <div class="alert alert-block alert-success alerttranfbon" style="display:none">
                                Actions transfn&eacute;r&eacute;es avec succes !
                            </div>
                            <div class="alert alert-block alert-success alertzangue" style="display:none">
                                suppression effectu&eacute; avec succes !
                            </div>
                            <div class="alert alert-block alert-danger alertformvide" style="display:none">
                                Le formulaire est vide !
                            </div>
                           <div class="row ">
                               <a href="javascript:history.go(-1)" class="btn btn-info btn-sm pull-left"><i class="fa fa-prev">Precedant</i></a>
                            </div>


                        </div>
                    </section>
                </section>

                <script src="sfhplugins/bootstrapvalidator/js/bootstrapValidator.js"></script>
                <script src="sfhadmin/sfhplugins/bootstrapvalidator/js/bootstrapValidator.min.js"></script>
                <script src="sfhadmin/sfhplugins/bootstrapvalidator/js/language/fr_FR.js"></script>
                <script src="sfhadmin/sfhplugins/datepicker/js/bootstrap-datepicker.js"></script>
                <script src="sfhadmin/sfhjs/script.js"></script>
                </body>
                </html>
