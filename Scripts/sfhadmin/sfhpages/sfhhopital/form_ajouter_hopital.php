
<div class="row">
    <div class="col-sm-12">
        <h4 class="page-header text-center"><pre>FORMULAIRE D'AJOUT D'UN HOPITAL </h4></pre> 
         
        <center>
        <form id="ajout_prod" name="formhopital" enctype="multipart/form-data" method="post" 
              action="index.php?page=<?php echo base64_encode('sfhpages/sfhhopital/ajouter_hopital'); ?>
              &pagecom=<?php echo NUM_PAGE + 1; ?>" >
            
            <div class="row">
                <div class="col-sm-6">
                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">Pays</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                <input value="<?php echo $_SESSION['formhopital'][NUM_PAGE]["pays"]; ?>" class="validate[required,custom
                       [onlyLetterNumber]] text-input form-control"  type="text" name="pays" required="">
                            </div>
                        </div>
                    </div>
                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">Nom</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                <input value="<?php echo $_SESSION['formhopital'][NUM_PAGE]["nomh"]; ?>" class="validate[required,custom
                       [onlyLetterNumber]] text-input form-control"  type="text" name="nomh" required=""/>
                            </div>
                        </div>
                    </div>
                      <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Adresse</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                <input value="<?php echo $_SESSION['formhopital'][NUM_PAGE]["adresse"]; ?>" class="validate[required,custom
                       [textAvecApostroph]] text-input form-control"  type="text" name="adresse" id="user" required=""/>
                            </div>
                        </div>
                    </div>
                        <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Boite Postale</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                <input value="<?php echo $_SESSION['formhopital'][NUM_PAGE]["boitePostale"]; ?>" class="validate[required,custom
                       [textAvecApostroph]] text-input form-control"  type="text" name="boitePostale" id="user"required="" />
                            </div>
                        </div>
                    </div>
                    
                </div>
                <div class="col-sm-6">
                     <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">Région</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                <input value="<?php echo $_SESSION['formhopital'][NUM_PAGE]["region"]; ?>" class="validate[required,custom
                       [onlyLetterNumber]] text-input form-control"  type="text" name="region" required="">
                            </div>
                        </div>
                    </div>
                   
                    
                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Ville</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                <input value="<?php echo $_SESSION['formhopital'][NUM_PAGE]["ville"]; ?>" class="validate[required,custom
                       [textAvecApostroph]] text-input form-control"  type="text" name="ville" required=""/>
                            </div>
                        </div>
                    </div>
<!--                     <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Date d'ajout</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                <input value="<?php echo $_SESSION['formhopital'][NUM_PAGE]["dateEnreg"]; ?>" class="validate[required,custom
                       [textAvecApostroph]] text-input form-control"  type="text" name="dateEnreg" id="user" />
                            </div>
                        </div>
                    </div>
                    -->
                      
                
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
        </center>
        </form>
    </div>
</div> 