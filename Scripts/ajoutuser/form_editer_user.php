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
        <h4 class="page-header text-center">Formulaire de modification dune region </h4>  

        <form id="ajout_prod" name="formregione" enctype="multipart/form-data" method="post" action="indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpregion/edit_region'); ?>&pagecom=<?php echo NUM_PAGE + 1; ?>&idregion=<?php echo $_REQUEST["idregion"]; ?>">
             <div class="row">
                <div class="col-sm-6">
                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">Code</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                <input value="<?php echo $_SESSION['formregione'][NUM_PAGE]["code"]; ?>" class="validate[required,custom[onlyLetterNumber]] text-input form-control" placeholder="Ex: CE,OU... " type="text" name="code" id="code" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Nom region</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                <input value="<?php echo $_SESSION['formregione'][NUM_PAGE]["region"]; ?>" class="validate[required,custom[textAvecApostroph]] text-input form-control" placeholder="Ex: Centre, OUEST, ..." type="text" name="region" id="nom" />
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
                    <button type="submit" name="inspays" class="btn btn-success"><i class="glyphicon glyphicon-check"></i> Modifier</button>
                    <button type="reset" class="btn btn-danger"><i class="glyphicon glyphicon-remove"></i> Effacer</button>
                    <a href="javascript:history.go(-1)" class="btn btn-warning"><i class="glyphicon glyphicon-backward"></i> Quitter</a>
                </div>
            </div>
        </form>
    </div>
</div> 