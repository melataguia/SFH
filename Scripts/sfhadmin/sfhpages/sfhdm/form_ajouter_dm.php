
//<?php
//$rsltmedecin = $ent->query("select * from utilisateur where role='medecin'") or die(mysqli_error($ent));
//?>

<div class="row">
    <div class="col-sm-12">
        <h4 class="page-header text-center"><span><pre>CREATION  DE  MON  DOSSIER  MEDICAL</pre></span></h4> 

        <center>
            <form id="ajout_prod" name="formdm" enctype="multipart/form-data" method="post" 
                  action="index2.php?page=<?php echo base64_encode('sfhpages/sfhdm/ajouter_dm'); ?>
                  &pagecom=<?php echo NUM_PAGE + 1; ?>" >

                <div class="row">
                    <div class="col-sm-6">
<!--                        <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Medecin</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-hospital-o"></i></span>
                                <select name="iduser" id="iduser" class="validate[required] text-input form-control" required="">
                                    <option value="" selected="selected">- Choisissez un Medecin-</option>
                                    <?php
                                    while ($rowmedecin = mysqli_fetch_assoc($rsltmedecin)) {
                                        ?>
                                        <option value="<?php echo $rowmedecin["iduser"]; ?>"
                                                <?php if ($rowmedecin["iduser"] == $_SESSION['formdm'][NUM_PAGE]["iduser"]) { ?> selected <?php } ?>>
                                            <?php echo $rowmedecin["fonction"]; ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>-->

                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label" >Sexe</label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                    <select value="<?php echo $_SESSION['formdm'][NUM_PAGE]["sexe"]; ?>" name="sexe" class="validate[required] text-input form-control"required="">
                                        <option value="" selected="selected">Quel est votre sexe-</option>

                                        <option value="Masculin">Masculin</option>
                                        <option value="Feminin">Feminin</option>
                                        <option value="Autres">Autres</option>

                                    </select>
                                </div>
                            </div>
                        </div>


                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label">Date de Naissance</label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-birthday-cake"></i></span>
                                    <input value="<?php echo $_SESSION['formdm'][NUM_PAGE]["dateNaissance"]; ?>" class="validate[required,custom
                                           [onlyLetterNumber]] text-input form-control"  type="date"  name="dateNaissance" >
                                </div>
                            </div>
                        </div>

                    
              

                <div class="form-group" style="margin-left:15px;">
                    <label class="control-label" >Age</label>
                    <div class="inputGroupContainer">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user"></i></span>
                            <input value="<?php echo $_SESSION['formdm'][NUM_PAGE]["age"]; ?>" class="validate[required,custom
                                   [textAvecApostroph]] text-input form-control"  type="text" name="age" required="" />
                        </div>
                    </div>
                </div>

                <div class="form-group" style="margin-left:15px;">
                    <label class="control-label" >Groupe sanguin</label>
                    <div class="inputGroupContainer">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user"></i></span>
                            <select name="groupeSanguin" class="validate[required] text-input form-control" required="">
                                <option value="" selected="selected">Mon groupe sanguin-</option>

                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="AB">AB</option>
                                <option value="O">O</option>
                                <option value="inconnue">Inconnue</option>


                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group" style="margin-left:15px;">
                    <label class="control-label" >Facteur Rhésus</label>
                    <div class="inputGroupContainer">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user"></i></span>
                            <select value="<?php echo $_SESSION['formdm'][NUM_PAGE]["facteurRhesus"]; ?>" name="facteurRhesus" class="validate[required] text-input form-control" required="">
                                <option value="" selected="selected">Mon facteur rhesus-</option>

                                <option value="RH+">RH+</option>
                                <option value="RH-">RH-</option>
                                <option value="inconnue">Inconnue</option>



                            </select>
                        </div>
                    </div>
                </div>
                        <div class="row">
                    <div class="col-sm-6">
                        <b style="color: red">Champs Obligatoires *</b>
                    </div>
                    <div class="col-sm-6">
                        <button type="submit" name="insuser" class="btn btn-success"><i class="fa fa-check"></i> Enregistrer</button>
                        <button type="reset" class="btn btn-danger"><i class="fa fa-remove"></i> Effacer</button>
                        <a href="javascript:history.go(-1)" class="btn btn-warning"><i class="fa fa-backward"></i> Quitter</a>
                    </div>
                </div>


                </div>
                <div class="col-sm-6">


                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">Taille (en CM)</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                <input value="<?php echo $_SESSION['formdm'][NUM_PAGE]["taille"]; ?>" class="validate[required,custom
                                       [onlyLetterNumber]] text-input form-control"  type="text" name="taille" required="" />
                            </div>
                        </div>
                    </div>


                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Poids (en KG)</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                <input value="<?php echo $_SESSION['formdm'][NUM_PAGE]["poids"]; ?>" class="validate[required,custom
                                       [textAvecApostroph]] text-input form-control"  type="text" name="poids" required="" />
                            </div>
                        </div>
                    </div>

                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >PreTraitements</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-hospital-o"></i></span>
                                <input value="<?php echo $_SESSION['formdm'][NUM_PAGE]["preTraitements"]; ?>" class="validate[required,custom
                                       [textAvecApostroph]] text-input form-control"  type="text" name="preTraitements" required="" />
                            </div>
                        </div>
                    </div>

                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">Allergies</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                <input value="<?php echo $_SESSION['formdm'][NUM_PAGE]["allergies"]; ?>" class="validate[required,custom
                                       [onlyLetterNumber]] text-input form-control"  type="text" name="allergies" required="">
                            </div>
                        </div>
                    </div>



                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">Maladies</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                <input value="<?php echo $_SESSION['formdm'][NUM_PAGE]["maladies"]; ?>" class="validate[required,custom
                                       [onlyLetterNumber]] text-input form-control"  type="text" name="maladies" required="">
                            </div>
                        </div>
                    </div>
                    
                    
                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">Plainte</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                <textarea value="<?php echo $_SESSION['formdm'][NUM_PAGE]["plainte"]; ?>" class="validate[required,custom
                                          [onlyLetterNumber]] text-input form-control"  name="plainte" required=""></textarea>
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
                        <?php if ($rowhopital["idhopital"] == $_SESSION['formmedecin'][NUM_PAGE]["idhopital"]) { ?> selected <?php } ?>>
                        <?php echo $rowhopital["nom"]; ?></option>
                        <?php
                    }
                    ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>-->








                </div>
                </div>
                
            </form>
        </center>

    </div>
</div>
