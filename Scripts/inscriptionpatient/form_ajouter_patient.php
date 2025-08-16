

<div class="row">
    <div class="col-sm-12">
        <h1 class="page-header text-center" style="font-size: 700px !important;"><pre><b>FOR<span>MU</span>LAIRE</b>   <b>D'INS<span>CRIP</span>TION</b>   <b>STRUGGLE<span>FOR</span>HEALTH</b></pre> </h1> 

        <center>
        <form id="ajout_prod" name="formpatient" enctype="multipart/form-data" method="post" 
              action="inscription.php >

            <div class="row">
                <div class="col-sm-6">
                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Nom <span style="color: red">*</span></label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                <input class="validate[required,custom[onlyLetterNumber]] text-input form-control"  type="text" name="nom" >
                            </div>
                        </div>
                    </div>
                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">Prenom<span style="color: red">*</span></label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                <input value="<?php echo $_SESSION['formpatient'][NUM_PAGE]["prenom"]; ?>" class="validate[required,custom
                                       [onlyLetterNumber]] text-input form-control"  type="text" name="prenom" />
                            </div>
                        </div>
                    </div>
                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Email<span style="color: red">*</span></label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
                                <input value="<?php echo $_SESSION['formpatient'][NUM_PAGE]["email"]; ?>" class="validate[required,custom
                                       [textAvecApostroph]] text-input form-control"  type="email" name="email"  />
                            </div>
                        </div>
                    </div>
                     <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Sexe<span style="color: red">*</span></label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                <select name="sexe" class="validate[required] text-input form-control">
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
                                <input value="<?php echo $_SESSION['formpatient'][NUM_PAGE]["telephone"]; ?>" class="validate[required,custom
                                       [onlyLetterNumber]] text-input form-control"  type="text" name="telephone" >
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
                                <input value="<?php echo $_SESSION['formpatient'][NUM_PAGE]["login"]; ?>" class="validate[required,custom
                                       [textAvecApostroph]] text-input form-control"  type="text" name="login" />
                            </div>
                        </div>
                    </div>


                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Mot de passe<span style="color: red">*</span></label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                                <input value="<?php echo $_SESSION['formpatient'][NUM_PAGE]["password"]; ?>" class="validate[required,custom
                                       [textAvecApostroph]] text-input form-control"  type="password" name="password" />
                            </div>
                        </div>
                    </div>

                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Pays<span style="color: red">*</span></label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-home"></i></span>
                                <input value="<?php echo $_SESSION['formpatient'][NUM_PAGE]["pays"]; ?>" class="validate[required,custom
                                       [textAvecApostroph]] text-input form-control"  type="text" name="pays" />
                            </div>
                        </div>
                    </div>

<!--                  <div class="form-group" style="margin-left:15px;">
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
 <?php if ($rowhopital["idhopital"] == $_SESSION['formpatient'][NUM_PAGE]["idhopital"]) { ?> selected <?php } ?>>
     <?php echo $rowhopital["nom"]; ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>-->
      <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Date de Naissance<span style="color: red">*</span></label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-birthday-cake"></i></span>
                                <input value="<?php echo $_SESSION['formpatient'][NUM_PAGE]["dateNaissance"]; ?>" class="validate[required,custom
                                       [textAvecApostroph]] text-input form-control"  type="date" name="dateNaissance" />
                            </div>
                        </div>
                    </div>
       <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Role<span style="color: red">*</span></label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                <select name="role" class="validate[required] text-input form-control">
                                    <option value="" selected="selected">Role</option>

                                        <option value="patient">Patient</option>
                                        
                                      
                                </select>
                            </div>
                        </div>
                    </div>


                 
                    
                </div>
            </div>
            <hr>
            <div class="row ">
                <div class="col-sm-12">
                    <b style="color: red">Champs Obligatoires *</b>
                </div>
                <div class="col-sm-12">
                    <button type="submit" name="insuser" class="btn btn-success"><i class="fa fa-check"></i> Enregistrer</button>
                    <button type="reset" class="btn btn-danger"><i class="fa fa-remove"></i> Effacer</button>
                    <a href="javascript:history.go(-1)" class="btn btn-warning"><i class="fa fa-backward"></i> Quitter</a>
                </div>
            </div>
        </form>
            </center>
        
    </div>
</div>
