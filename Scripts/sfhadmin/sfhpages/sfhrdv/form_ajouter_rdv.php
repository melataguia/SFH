

<?php
$rsltmedecin = $ent->query("select * from utilisateur where role='medecin'") or die(mysqli_error($ent));
?>

<div class="row">
    <div class="col-sm-12">
       <h4 class="page-header text-center"><pre>PRENDRE UN RENDEZ-VOUS</pre></h4>

        <center>
            <form id="ajout_prod" name="formrdv" enctype="multipart/form-data" method="post" 
                  action="index2.php?page=<?php echo base64_encode('sfhpages/sfhrdv/ajouter_rdv'); ?>
                  &pagecom=<?php echo NUM_PAGE + 1; ?>" >

                <div class="row">
                    <div class="col-sm-8">
                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Medecin</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-hospital-o"></i></span>
                                <select name="iduser" id="iduser" class="validate[required] text-input form-control" required="">
                                    <option value="" selected="selected">- Choisissez un Medecin-</option>
                                    <?php
                                    while ($rowmedecin = mysqli_fetch_assoc($rsltmedecin)) {
                                        ?>
                                        <option value="<?php echo $rowmedecin["iduser"]; ?>"
                                                <?php if ($rowmedecin["iduser"] == $_SESSION['formrdv'][NUM_PAGE]["iduser"]) { ?> selected <?php } ?>>
                                            <?php echo $rowmedecin["login"]; ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    </div>

                    
                     <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Motif du Rdv<span style="color: red">*</span></label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-hospital-o"></i></span>
                                <input value="<?php echo $_SESSION['formrdv'][NUM_PAGE]["motif"]; ?>" class="validate[required,custom
                                       [textAvecApostroph]] text-input form-control"  type="text" name="motif" required="" />
                            </div>
                        </div>
                    </div>



                    
                     <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Date et heure du rendez-vous<span style="color: red">*</span></label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-birthday-cake"></i></span>
                                <input value="<?php echo $_SESSION['formrdv'][NUM_PAGE]["dateRdv"]; ?>" class="validate[required,custom
                                       [textAvecApostroph]] text-input form-control"  type="datetime-local" name="dateRdv" required="" />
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
