

<?php
//$rslthopital = $ent->query("select * from hopital") or die(mysqli_error($ent));
//
?>

<div class="row">
    <div class="col-sm-12">


        <h1 class="page-header text-center" style="font-size: 700px !important;"><pre><b>FOR<span>MU</span>LAIRE</b>   <b>D'AJ<span>O</span>UT</b>   <b>D'<span>U</span>N</b> <b>ME<span>DE</span>CIN</b></pre> </h1> 

        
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
            <form id="ajout_prod" name="formedecin" enctype="multipart/form-data" method="post" 
                  action="index.php?page=<?php echo base64_encode('sfhpages/sfhmedecin/ajouter_medecin'); ?>
                  &pagecom=<?php echo NUM_PAGE + 1; ?>" >

                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label">Nom<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                    <input value="<?php echo $_SESSION['formedecin'][NUM_PAGE]["nom"]; ?>" class="validate[required,custom
                                           [onlyLetterNumber]] text-input form-control"  type="text" name="nom" required="">
                                </div>
                            </div>
                        </div>
                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label">Prenom<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                    <input value="<?php echo $_SESSION['formedecin'][NUM_PAGE]["prenom"]; ?>" class="validate[required,custom
                                           [onlyLetterNumber]] text-input form-control"  type="text" name="prenom"required="" />
                                </div>
                            </div>
                        </div>
                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label" >Email<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
                                    <input value="<?php echo $_SESSION['formedecin'][NUM_PAGE]["email"]; ?>" class="validate[required,custom
                                           [textAvecApostroph]] text-input form-control"  type="email" name="email"required=""  />
                                </div>
                            </div>
                        </div>
                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label" >Sexe<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                    <select name="sexe" class="validate[required] text-input form-control" required="">
                                        <option value="" selected="selected">Quel est votre sexe-</option>

                                        <option value="Masculin">Masculin</option>
                                        <option value="Feminin">Feminin</option>

                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label">Telephone<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-phone"></i></span>
                                    <input value="<?php echo $_SESSION['formedecin'][NUM_PAGE]["telephone"]; ?>" class="validate[required,custom
                                           [onlyLetterNumber]] text-input form-control"  type="text" name="telephone" required="" >
                                </div>
                            </div>
                        </div>


                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label" >Date de Naissance<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-birthday-cake"></i></span>
                                    <input value="<?php echo $_SESSION['formedecin'][NUM_PAGE]["dateNaissance"]; ?>" class="validate[required,custom
                                           [textAvecApostroph]] text-input form-control"  type="date" name="dateNaissance"required="" />
                                </div>
                            </div>
                        </div>



                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label" >Etablissent Frequenté<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-home"></i></span>
                                    <input value="<?php echo $_SESSION['formedecin'][NUM_PAGE]["pays"]; ?>" class="validate[required,custom
                                           [textAvecApostroph]] text-input form-control"  type="text" name="etude" required="" />
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-sm-6">




                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label" >Login<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-user-circle"></i></span>
                                    <input value="<?php echo $_SESSION['formedecin'][NUM_PAGE]["login"]; ?>" class="validate[required,custom
                                           [textAvecApostroph]] text-input form-control"  type="text" name="login" required=""/>
                                </div>
                            </div>
                        </div>


                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label" >Mot de passe<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                                    <input value="<?php echo $_SESSION['formedecin'][NUM_PAGE]["password"]; ?>" class="validate[required,custom
                                           [textAvecApostroph]] text-input form-control"  type="password" name="password" required=""/>
                                </div>
                            </div>
                        </div>

                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label" >Pays<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-home"></i></span>
                                    <input value="<?php echo $_SESSION['formedecin'][NUM_PAGE]["pays"]; ?>" class="validate[required,custom
                                           [textAvecApostroph]] text-input form-control"  type="text" name="pays" required="" />
                                </div>
                            </div>
                        </div>


                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label" >Année d'experience<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-home"></i></span>
                                    <input value="<?php echo $_SESSION['formedecin'][NUM_PAGE]["pays"]; ?>" class="validate[required,custom
                                           [textAvecApostroph]] text-input form-control"  type="text" name="anneexperience" required="" />
                                </div>
                            </div>
                        </div>


                        
                        <!--<-- <div class="form-group" style="margin-left:15px;">
                                                <label class="control-label" >Hopital</label>
                                                <div class="inputGroupContainer">
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><i class="fa fa-hospital-o"></i></span>
                                                        <select name="idhopital" id="idhopital" class="validate[required] text-input form-control">
                                                            <option value="" selected="selected">- Choisissez un hopital-</option>
                        <?php
                        while ($rowhopital = mysqli_fetch_assoc($rslthopital)) {
                            ?>
                                                                    <option value="<?php echo $rowhopital["idhopital"]; ?>"
                            <?php if ($rowhopital["idhopital"] == $_SESSION['formedecin'][NUM_PAGE]["idhopital"]) { ?> selected <?php } ?>>
                            <?php echo $rowhopital["nom"]; ?></option>
                            <?php
                        }
                        ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>-->
                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label" >Role<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                    <select name="role" class="validate[required] text-input form-control" required="">
                                        <option value="" selected="selected">Role</option>

                                        <option value="medecin">medecin</option>


                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label" >Fonction<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                    <select name="fonction" class="validate[required] text-input form-control" required="">
                                        <option value="" selected="selected">Fonction</option>

                                        <option value="generaliste">Generaliste</option>
                                        <option value="Chirurgien">Chirurgien</option>
                                        <option value="Cardiologue">Cardiologue</option>
                                        <option value="Pédiathre">Pédiathre</option>
                                        <option value="Urologue">Urologue</option>
                                        <option value="Ophtamologue">Ophtamologue</option>
                                        <option value="Neurologue">Neurologue</option>
                                        <option value="Dentiste">Dentiste</option>
                                        <!--                                                <option value="specialiste">Specialiste</option>-->


                                    </select>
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
