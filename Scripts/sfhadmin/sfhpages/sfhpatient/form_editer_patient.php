
<div class="row">
    <div class="col-sm-12">
        <h4 class="page-header text-center"><pre>Editer mon profil</pre></h4> 

        <center>
            <form id="inscrip_client_form"enctype="multipart/form-data" action="index2.php?page=<?php echo base64_encode('sfhpages/sfhpatient/editer_patient'); ?>
                  &pagecom=<?php echo NUM_PAGE + 1; ?>" class="form-signin" method="post" style="margin: 30px">
    <!--                    <select name="role" value=""class="form-control" required="" placeholder="Entrez votre fonction">
                            <option value="invite">invite</option>
                            <option value="administrateur">administrateur</option>  
                        </select><br><br>-->
                <input type="hidden" value="<?php echo $_GET['iduser']; ?>" name="iduser">
                
                <div class="row">
                <div class="col-sm-6">
                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Nom <span style="color: red">*</span></label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                <input value="<?php echo $_SESSION['formpatient'][NUM_PAGE]["nom"]; ?>" class="validate[required,custom
                                       [onlyLetterNumber]] text-input form-control"  type="text" name="nom"  required="">
                            </div>
                        </div>
                    </div>
                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">Prenom<span style="color: red">*</span></label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                <input value="<?php echo $_SESSION['formpatient'][NUM_PAGE]["prenom"]; ?>" class="validate[required,custom
                                       [onlyLetterNumber]] text-input form-control"  type="text" name="prenom" required=""/>
                            </div>
                        </div>
                    </div>
                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Email<span style="color: red">*</span></label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
                                <input value="<?php echo $_SESSION['formpatient'][NUM_PAGE]["email"]; ?>" class="validate[required,custom
                                       [textAvecApostroph]] text-input form-control"  type="email" name="email" required="" />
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
                                <input value="<?php echo $_SESSION['formpatient'][NUM_PAGE]["telephone"]; ?>" class="validate[required,custom
                                       [onlyLetterNumber]] text-input form-control"  type="text" name="telephone" required="" >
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
                                       [textAvecApostroph]] text-input form-control"  type="text" name="login" required=""/>
                            </div>
                        </div>
                    </div>


                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Mot de passe<span style="color: red">*</span></label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                                <input value="<?php echo $_SESSION['formpatient'][NUM_PAGE]["password"]; ?>" class="validate[required,custom
                                       [textAvecApostroph]] text-input form-control"  type="password" name="password" required=""/>
                            </div>
                        </div>
                    </div>

                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Pays<span style="color: red">*</span></label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-home"></i></span>
                                <input value="<?php echo $_SESSION['formpatient'][NUM_PAGE]["pays"]; ?>" class="validate[required,custom
                                       [textAvecApostroph]] text-input form-control"  type="text" name="pays" required=""/>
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
                                       [textAvecApostroph]] text-input form-control"  type="date" name="dateNaissance" required="" />
                            </div>
                        </div>
                    </div>
       <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Role<span style="color: red">*</span></label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                <select name="role" class="validate[required] text-input form-control" required="" >
                                    <option value="" selected="selected">Role</option>

                                        <option value="patient">Patient</option>
                                        
                                      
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
                        <button type="submit" name="insuser" class="btn btn-success"><i class="fa fa-check"></i> Modifier</button>
                        <button type="reset" class="btn btn-danger"><i class="fa fa-remove"></i> Effacer</button>
                        <a href="javascript:history.go(-1)" class="btn btn-warning"><i class="fa fa-backward"></i> Quitter</a>
                    </div>
                </div>
        </center>
        </form>
    </div>
</div> 