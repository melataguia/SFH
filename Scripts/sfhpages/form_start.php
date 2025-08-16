<script language="JavaScript">
//   
//    jQuery(document).ready(function() {
//        // binds form submission and fields to the validation engine
////        jQuery("#voyage_form").validationEngine('attach');
//        jQuery("#ajout_prod").validationEngine('attach');
//
//    });
//
//    /**
//     *
//     * @param {jqObject} the field where the validation applies
//     * @param {Array[String]} validation rules for this field
//     * @param {int} rule index
//     * @param {Map} form options
//     * @return an error string if validation failed
//     */
//    function checkHELLO(field, rules, i, options) {
//        if (field.val() != "HELLO") {
//            // this allows to use i18 for the error msgs
//            return options.allrules.validate2fields.alertText;
//        }
//    }

</script>

<div class="row">
    <div class="col-sm-12">
        <h4 class="page-header text-center">Formulaire de mise ajour de la date</h4>  
            <div class="row">
                <div class="col-sm-6">
                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">Date</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                <input type="text" id="date1" placeholder="date" name="date" class="form-control form-white" data-date-format="dd-mm-yyyy" required/>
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
                    <button type="submit" name="" class="btn btn-success"><i class="glyphicon glyphicon-check"></i> Valider</button>
                </div>
            </div>
        <hr>
        <div class="col-sm-6">
         <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">Date</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                <input type="text" id="date2" placeholder="date" name="date" class="form-control form-white" data-date-format="dd-mm-yyyy" required/>
                            </div>
                        </div>
                        </div>
                    </div>
        <div class="col-sm-6">
         <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">Date</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                <input type="text" id="date3" placeholder="date" name="date" class="form-control form-white" data-date-format="dd-mm-yyyy" required/>
                            </div>
                        </div>
                        </div>
                    </div>
        <div class="row">
                <div class="col-sm-6">
                </div>
                <div class="col-sm-6">
                    <button type="submit" name="" class="btn btn-success"><i class="glyphicon glyphicon-check"></i> Valider</button>
                </div>
            </div>
        
        
    </div>
</div> 