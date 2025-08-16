

<?php
//$rsltmedecin = $ent->query("select * from utilisateur where role='medecin'") or die(mysqli_error($ent));
//?>

<div class="row">
    <div class="col-sm-12">
       <h4 class="page-header text-center"><pre>REDACTION DE LA PRESCRIPTION</pre></h4>

        <center>
            <form id="ajout_prod" name="formpresc" enctype="multipart/form-data" method="post" 
                  action="index3.php?page=<?php echo base64_encode('sfhpages/sfhpresc/ajouter_presc'); ?>
                  &pagecom=<?php echo NUM_PAGE + 1; ?>" >

                <div class="row">
                    <div class="col-sm-8">
                     <div class="form-group" style="margin-left:15px;">
                            <label class="control-label" >Type de Prescription</label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                    <select value="<?php echo $_SESSION['formpresc'][NUM_PAGE]["genre"]; ?>" name="genre" class="validate[required] text-input form-control"required="">
                                        <option value="" selected="selected">Type de prescription-</option>

                                        <option value="Ordonnance">Ordonnance</option>
                                        <option value="Examen">Examen</option>

                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">Libelle</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                <textarea value="<?php echo $_SESSION['formpresc'][NUM_PAGE]["libellePrescription"]; ?>" class="validate[required,custom
                                          [onlyLetterNumber]] text-input form-control"  name="libellePrescription" required=""></textarea>
                            </div>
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
                        <button type="submit" name="insuser" class="btn btn-success"><i class="fa fa-check"></i> Enregistrer</button>
                        <button type="reset" class="btn btn-danger"><i class="fa fa-remove"></i> Effacer</button>
                        <a href="javascript:history.go(-1)" class="btn btn-warning"><i class="fa fa-backward"></i> Quitter</a>
                    </div>
                </div>
            </form>
        </center>

    </div>
</div>
