

<div class="row">
    <div class="col-sm-12">
        <h4 class="page-header text-center"><pre>FORMULAIRE D'EDITION D'UN HOPITAL </pre></h4> 
         
        <center>
                <form id="inscrip_client_form"enctype="multipart/form-data" action="index.php?page=<?php echo base64_encode('sfhpages/sfhhopital/editer_hopital'); ?>
              &pagecom=<?php echo NUM_PAGE + 1; ?>" class="form-signin" method="post" style="margin: 30px">
<!--                    <select name="role" value=""class="form-control" required="" placeholder="Entrez votre fonction">
                        <option value="invite">invite</option>
                        <option value="administrateur">administrateur</option>  
                    </select><br><br>-->
                    <input type="hidden" value="<?php echo $_GET['idhopital']; ?>" name="idhopital">
                    <label class="control-label">Pays<span style="color: red">*</span></label>
                    <input value="<?php echo $_SESSION['formhopital'][NUM_PAGE]["pays"]; ?>" type="text" name="pays" id="pays" class="form-control form-white" required="" 
                            class="validate[custom[onlyLetterSp]] text-input form-control" /></br>
                    <label class="control-label">Nom<span style="color: red">*</span></label>
                    <input value="<?php echo $_SESSION['formhopital'][NUM_PAGE]["nomh"]; ?>" type="text" name="nomh" id="Nom" class="form-control form-white" required=""  
                            class="validate[required,custom[onlyLetterSp]] text-input form-control"  /></br>
                    <label class="control-label">Adresse<span style="color: red">*</span></label>
                     <input  value="<?php echo $_SESSION['formhopital'][NUM_PAGE]["adresse"]; ?>"type="text" name="adresse" id="adresse" class="form-control form-white" required=""
                          class="validate[required] text-input form-control"  /></br>
                     <label class="control-label">Boite Postale<span style="color: red">*</span></label>
                     <input  value="<?php echo $_SESSION['formhopital'][NUM_PAGE]["boitePostale"]; ?>"type="text" name="boitePostale" id="boitePostale" class="form-control form-white" required=""
                           class="validate[required,equals[passcl1]] text-input form-control"  /></br>
                     <label class="control-label">Region<span style="color: red">*</span></label>
                    <input value="<?php echo $_SESSION['formhopital'][NUM_PAGE]["region"]; ?>" type="text" name="region" id="region"  class="form-control form-white"
                           required="" class="validate[required,custom[onlyLetterSp]] text-input form-control" /></br>
                    <label class="control-label">Ville<span style="color: red">*</span></label>
                    <input value="<?php echo $_SESSION['formhopital'][NUM_PAGE]["ville"]; ?>" type="text" name="ville" id="ville"  class="form-control form-white"
                           required="" class="validate[required,custom[onlyLetterSp]] text-input form-control"  /></br>
         <div class="row">
                <div class="col-sm-6">
                    <b style="color: red">Champs Obligatoires *</b>
                </div>
                <div class="col-sm-6">
                    <button type="submit" name="insuser" class="btn btn-success"><i class="fa fa-check"></i> Modifier</button>
                    <button type="reset" class="btn btn-danger"><i class="fa fa-remove"></i> Annuler</button>
                    <a href="javascript:history.go(-1)" class="btn btn-warning"><i class="fa fa-backward"></i> Quitter</a>
                </div>
            </div>
        </center>
        </form>
    </div>
</div> 