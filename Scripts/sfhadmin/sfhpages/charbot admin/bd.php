

<?php
//$rslthopital = $ent->query("select * from hopital") or die(mysqli_error($ent));
//
?>

<div class="row">
    <div class="col-sm-12">


        <h1 class="page-header text-center" style="font-size: 700px !important;"><pre><b>FOR<span>MU</span>LAIRE</b>   <b>D'AJ<span>O</span>UT</b>   <b>QUES<span>TION  </span>ET</b> <bspan>RE</span>PONSE</b></pre> </h1> 

        
<!--        if (isset($_POST['formmedecin'])) {//l'utilisateur à cliqué sur "S'inscrire", on demande donc si les champs sont défini avec "isset"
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
            <form id="ajout_prod" name="formmedecin" enctype="multipart/form-data" method="post" 
                  action="index.php?page=<?php echo base64_encode('sfhpages/charbot admin/admin'); ?>
                  &pagecom=<?php echo NUM_PAGE + 1; ?>" >

                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label">Questions<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                    <input value="<?php echo $_SESSION['formmedecin'][NUM_PAGE]["queries"]; ?>" class="validate[required,custom
                                           [onlyLetterNumber]] text-input form-control"  type="text" name="queries" required="">
                                </div>
                            </div>
                        </div>
                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label">Reponses<span style="color: red">*</span></label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                    <input value="<?php echo $_SESSION['formmedecin'][NUM_PAGE]["replies"]; ?>" class="validate[required,custom
                                           [onlyLetterNumber]] text-input form-control"  type="text" name="replies"required="" />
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
