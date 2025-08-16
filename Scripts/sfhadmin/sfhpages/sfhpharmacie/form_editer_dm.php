<?php //
//$rslthopital = $ent->query("select * from hopital") or die(mysqli_error($ent));
?>

<div class="row">
    <div class="col-sm-12">
        <h4 class="page-header text-center"><pre>D I A G N O S T I C</pre></h4> 

        <center>
            <form id="inscrip_client_form"enctype="multipart/form-data" action="index3.php?page=<?php echo base64_encode('sfhpages/sfhmedecin/editer_dm'); ?>
                  &pagecom=<?php echo NUM_PAGE + 1; ?>" class="form-signin" method="post" style="margin: 30px">
    <!--                    <select name="role" value=""class="form-control" required="" placeholder="Entrez votre fonction">
                            <option value="invite">invite</option>
                            <option value="administrateur">administrateur</option>  
                        </select><br><br>-->
                <input type="hidden" value="<?php echo $_GET['iddossierMedical']; ?>" name="iddossierMedical">
                
                    <div class="row">
                    <div class="col-sm-9">

            
<!--
                <div class="form-group" style="margin-left:15px;">
                    <label class="control-label" >Age</label>
                    <div class="inputGroupContainer">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user"></i></span>
                            <input readonly="" value="<?php echo $_SESSION['formdm'][NUM_PAGE]["age"]; ?>" class="validate[required,custom
                                   [textAvecApostroph]] text-input form-control"  type="text" name="age"  />
                        </div>
                    </div>
                </div>-->


                        <div class="row">
                             <div class="form-group" style="margin-left:15px;">
                              
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-edit"></i></span>
                                <textarea  value="<?php echo $_SESSION['formdm'][NUM_PAGE]["diagnostic"]; ?>" class="validate[required,custom
                                          [onlyLetterNumber]] text-input form-control"  name="diagnostic" ></textarea>
                            </div>
                        </div>
                    </div>
                            
                            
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


<!--                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">Taille (en CM)</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                <input readonly="" value="<?php echo $_SESSION['formdm'][NUM_PAGE]["taille"]; ?>" class="validate[required,custom
                                       [onlyLetterNumber]] text-input form-control"  type="text" name="taille"  />
                            </div>
                        </div>
                    </div>-->


<!--                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Poids (en KG)</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                <input readonly="" value="<?php echo $_SESSION['formdm'][NUM_PAGE]["poids"]; ?>" class="validate[required,custom
                                       [textAvecApostroph]] text-input form-control"  type="text" name="poids"  />
                            </div>
                        </div>
                    </div>-->

<!--                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >PreTraitements</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-hospital-o"></i></span>
                                <input readonly="" value="<?php echo $_SESSION['formdm'][NUM_PAGE]["preTraitements"]; ?>" class="validate[required,custom
                                       [textAvecApostroph]] text-input form-control"  type="text" name="preTraitements"  />
                            </div>
                        </div>
                    </div>-->

<!--                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">Allergies</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                <input readonly=""  value="<?php echo $_SESSION['formdm'][NUM_PAGE]["allergies"]; ?>" class="validate[required,custom
                                       [onlyLetterNumber]] text-input form-control"  type="text" name="allergies" >
                            </div>
                        </div>
                    </div>-->



<!--                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">Maladies</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                <input readonly="" value="<?php echo $_SESSION['formdm'][NUM_PAGE]["maladies"]; ?>" class="validate[required,custom
                                       [onlyLetterNumber]] text-input form-control"  type="text" name="maladies" >
                            </div>
                        </div>
                    </div>
                    -->
<!--                    
                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">Plainte</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                <textarea value="<?php echo $_SESSION['formdm'][NUM_PAGE]["plainte"]; ?>" readonly="" value="<?php echo $_SESSION['formdm'][NUM_PAGE]["plainte"]; ?>" class="validate[required,custom
                                          [onlyLetterNumber]] text-input form-control"  name="plainte" ></textarea>
                            </div>
                        </div>
                    </div>-->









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