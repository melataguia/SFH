

<?php
//$rsltmedecin = $ent->query("select * from utilisateur where role='medecin'") or die(mysqli_error($ent));
//?>

<div class="row">
    <div class="col-sm-12">
       <h4 class="page-header text-center"><pre>VEUILLEZ CHOISIR UN MODE DE PAIEMENT</pre></h4>

        <center>
            <form id="ajout_prod" name="formpresc" enctype="multipart/form-data" method="post" 
                  action="index2.php?page=<?php echo base64_encode('sfhpages/sfhpaie/ajouter_paie'); ?>
                  &pagecom=<?php echo NUM_PAGE + 1; ?>" >

                <div class="row">
                    <div class="col-sm-8">
                     <div class="form-group" style="margin-left:15px;">
                            <label class="control-label" >Veuillez choisir un mode de paiement</label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                    <select value="<?php echo $_SESSION['formpresc'][NUM_PAGE]["genre"]; ?>" name="#" class="validate[required] text-input form-control"required="">
                                        <option value="" selected="selected">Type de paiement-</option>

                                        <option value="Ordonnance">Mobile Money</option>
                                        <option value="Examen">Paypal</option>

                                    </select>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    
                    


                    









                    </div>
                </div>
                <div class="row">
                    <center>
                    <div class="col-sm-6">
                        <button type="" name="" class="btn btn-success"><i class=""></i> Valider </button>
                        <button type="reset" class="btn btn-danger"><i class="fa fa-remove"></i> Effacer</button>
                        <a href="javascript:history.go(-1)" class="btn btn-warning"><i class="fa fa-backward"></i> Quitter</a>
                    </div></center>
                </div>
            </form>
        </center>

    </div>
</div>
