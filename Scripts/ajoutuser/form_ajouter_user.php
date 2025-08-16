<script language="JavaScript">
   
    jQuery(document).ready(function() {
        // binds form submission and fields to the validation engine
//        jQuery("#voyage_form").validationEngine('attach');
        jQuery("#ajout_prod").validationEngine('attach');

    });

    /**
     *
     * @param {jqObject} the field where the validation applies
     * @param {Array[String]} validation rules for this field
     * @param {int} rule index
     * @param {Map} form options
     * @return an error string if validation failed
     */
    function checkHELLO(field, rules, i, options) {
        if (field.val() != "HELLO") {
            // this allows to use i18 for the error msgs
            return options.allrules.validate2fields.alertText;
        }
    }

</script>

<div class="row">
    <div class="col-sm-12">
        <h4 class="page-header text-center">Formulaire dAjout d'un utilsateur </h4>
         <center>
                <form id="inscrip_client_form" action="#" class="form-signin" method="post" style="margin: 30px">
                    <select name="role" class="form-control" required="" placeholder="Entrez votre fonction">
                        <option value="">invite</option>
                        <option value="">administrateur</option>  
                    </select><br><br>
                    <input type="text" name="prenom" id="prenom" class="form-control form-white" required="" 
                           placeholder="Pr&eacute;nom" class="validate[custom[onlyLetterSp]] text-input form-control" /></br>
                    <input type="text" name="login" id="login" class="form-control form-white" required=""  
                           placeholder="login" class="validate[required,custom[onlyLetterSp]] text-input form-control" /></br>
                     <input type="password" name="pass" id="pass" class="form-control form-white" required=""
                           placeholder="mot de passe" class="validate[required] text-input form-control" /></br>
                     <input type="password" name="pass" id="pass" class="form-control form-white" required=""
                           placeholder="confirmer le mot de passe" class="validate[required,equals[passcl1]] text-input form-control" /></br>
                     <input type="datetime" name="dateuser" id="dateuser" class="form-control form-white" required=""
                           placeholder="date du jour" class="validate[required,equals[passcl1]] text-input form-control" /></br>
                    <input type="text" name="nom" id="nom" placeholder="nom" class="form-control form-white"
                           required="" class="validate[required,custom[onlyLetterSp]] text-input form-control" /></br>
                    <button class="btn text-muted text-center btn-warning" name="inscriptiontramsec" type="submit">
                        <i class="icon-check"></i> Enregistrer</button>
                </form
            </center>
        
<!--        <form id="ajout_prod" name="formuser" enctype="multipart/form-data" method="post" action="indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpuser/ajouter_user'); ?>&pagecom=<?php echo NUM_PAGE + 1; ?>">
            
            <div class="row">
                <div class="col-sm-6">
                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">nom User</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                <input value="<?php echo $_SESSION['formuser'][NUM_PAGE]["nom"]; ?>" class="validate[required,custom[onlyLetterNumber]] text-input form-control" placeholder="Ex: LT,CE,... " type="text" name="code" id="code" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">Prenom User</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                <input value="<?php echo $_SESSION['formuser'][NUM_PAGE]["prenom"]; ?>" class="validate[required,custom[onlyLetterNumber]] text-input form-control" placeholder="Ex: LT,CE,... " type="text" name="code" id="code" />
                            </div>
                        </div>
                    </div>-->
<!--                </div>-->
<!--                <div class="col-sm-6">
                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >login</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                <input value="<?php echo $_SESSION['formuser'][NUM_PAGE]["login"]; ?>" class="validate[required,custom[textAvecApostroph]] text-input form-control" placeholder="Ex: ZANGUE, SIGNING, ..." type="text" name="user" id="user" />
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
                    <button type="submit" name="insregion" class="btn btn-success"><i class="glyphicon glyphicon-check"></i> Enregistrer</button>
                    <button type="reset" class="btn btn-danger"><i class="glyphicon glyphicon-remove"></i> Effacer</button>
                    <a href="javascript:history.go(-1)" class="btn btn-warning"><i class="glyphicon glyphicon-backward"></i> Quitter</a>
                </div>
            </div>
        </form>-->
    </div>
</div> 