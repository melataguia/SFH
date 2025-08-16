

<?php
//$rslthopital = $ent->query("select * from hopital") or die(mysqli_error($ent));
//
?>

<div class="row">
    <div class="col-sm-12">


        <h1 class="page-header text-center" style="font-size: 700px !important;"><pre><b>FOR<span>MU</span>LAIRE</b>   <b>D'AJ<span>O</span>UT</b>   <b>D'<span>U</span>NE</b> <b>PHAR<span>MA</span>CIE</b></pre> </h1> 

        
<!--        if (isset($_POST['formedecin'])) {//l'utilisateur à cliqué sur "S'inscrire", on demande donc si les champs sont défini avec "isset"
            if (empty($_POST['login'])) {//le champ login est vide, on arrête l'exécution du script et on affiche un message d'erreur
                echo "<script>alert('Le champ login est vide.')</script>";
            } elseif (!preg_match("#^[a-z]+$#", $_POST['login'])) {//le champ login est renseigné mais ne convient pas au format qu'on souhaite qu'il soit, soit: que des lettres minuscule + des chiffres (je préfère personnellement enregistrer le login de mes utilisateur en minuscule afin de ne pas avoir deux login identique mais différents comme par exemple: Admin et admin)
                echo "<script>alert('Le login doit être renseigné en lettres minuscules sans accents, sans caractères spéciaux.')</script>";
            } elseif (strlen($_POST['login']) > 25) {//le login est trop long, il dépasse 25 caractères
                echo "Le login est trop long, il dépasse 25 caractères.";
            } elseif (empty($_POST['nom'])) {//le champ nom est vide
                echo "<script>alert('Le champ nom est vide.')</script>";
            } elseif (!preg_match("#^[a-z]+$#", $_POST['nom'])) {//le champ nom est renseigné mais ne convient pas au format qu'on souhaite qu'il soit, soit: que des lettres minuscule + des chiffres (je préfère personnellement enregistrer le login de mes utilisateur en minuscule afin de ne pas avoir deux login identique mais différents comme par exemple: Admin et admin)
                echo "<script>alert('Le nom doit être renseigné en lettres minuscules sans accents, sans caractères spéciaux.')</script>";
            } elseif (empty($_POST['prenom'])) {//le champ prenom est vide
                echo "<script>alert('Le champ prenom est vide.')</script>";
            } elseif (!preg_match("#^[a-z]+$#", $_POST['prenom'])) {//le champ prenom est renseigné mais ne convient pas au format qu'on souhaite qu'il soit, soit: que des lettres minuscule + des chiffres (je préfère personnellement enregistrer le login de mes utilisateur en minuscule afin de ne pas avoir deux login identique mais différents comme par exemple: Admin et admin)
                echo "<script>alert('Le prenom doit être renseigné en lettres minuscules sans accents, sans caractères spéciaux, peut-etre constitue de chiffres mais pas en totalite')</script>";
            }
        }
        -->

        <center>
            <form id="ajout_prod" name="forphar" enctype="multipart/form-data" method="post" 
                  action="index.php?page=<?php echo base64_encode('sfhpages/sfhpharmacie/ajouter_pharmacie'); ?>
                  &pagecom=<?php echo NUM_PAGE + 1; ?>" >

                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label">Nom<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                    <input value="<?php echo $_SESSION['forphar'][NUM_PAGE]["nompharmacie"]; ?>" class="validate[required,custom
                                           [onlyLetterNumber]] text-input form-control"  type="text" name="nompharmacie" required="">
                                </div>
                            </div>
                        </div>
                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label">Email<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                    <input value="<?php echo $_SESSION['forphar'][NUM_PAGE]["adressepharmacie"]; ?>" class="validate[required,custom
                                           [onlyLetterNumber]] text-input form-control"  type="text" name="adressepharmacie"required="" />
                                </div>
                            </div>
                        </div>
                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label" >Telephone<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
                                    <input value="<?php echo $_SESSION['forphar'][NUM_PAGE]["telpharmacie"]; ?>" class="validate[required,custom
                                           [textAvecApostroph]] text-input form-control"  type="number" name="telpharmacie"required=""  />
                                </div>
                            </div>
                        </div>
                       

                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label">Nom Quartier<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-phone"></i></span>
                                    <input value="<?php echo $_SESSION['forphar'][NUM_PAGE]["nomquartierp"]; ?>" class="validate[required,custom
                                           [onlyLetterNumber]] text-input form-control"  type="text" name="nomquartierp" required="" >
                                </div>
                            </div>
                        </div>


                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label" >Horaire<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-birthday-cake"></i></span>
                                    <input value="<?php echo $_SESSION['forphar'][NUM_PAGE]["horaire"]; ?>" class="validate[required,custom
                                           [textAvecApostroph]] text-input form-control"  type="date" name="horaire"required="" />
                                </div>
                            </div>
                        </div>



                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label" >Latitude<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-home"></i></span>
                                    <input value="<?php echo $_SESSION['forphar'][NUM_PAGE]["latitude"]; ?>" class="validate[required,custom
                                           [textAvecApostroph]] text-input form-control"  type="text" name="latitude" required="" />
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-sm-6">




                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label" >Longitude<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-user-circle"></i></span>
                                    <input value="<?php echo $_SESSION['forphar'][NUM_PAGE]["longitude"]; ?>" class="validate[required,custom
                                           [textAvecApostroph]] text-input form-control"  type="text" name="longitude" required=""/>
                                </div>
                            </div>
                        </div>


                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label" >Carte<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                                    <input value="<?php echo $_SESSION['forphar'][NUM_PAGE]["carte"]; ?>" class="validate[required,custom
                                           [textAvecApostroph]] text-input form-control"  type="image" name="carte" required=""/>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <b style="color: red">Champs Obligatoires *</b>
                    </div>
                    <div class="col-sm-6">
                        <button type="submit" name="insuser" class="btn btn-success"><i class="fa fa-check"></i> Ajouter</button>
                        <button type="reset" class="btn btn-danger"><i class="fa fa-remove"></i> Annuler</button>
                        <a href="javascript:history.go(-1)" class="btn btn-warning"><i class="fa fa-backward"></i> Quitter</a>
                    </div>
                </div>
            </form>
        </center>

    </div>
</div>
