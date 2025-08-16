<?php
$rslthopital = $ent->query("select * from hopital") or die(mysqli_error($ent));
$rsltmedecin = $ent->query("select * from utilisateur where role='medecin'") or die(mysqli_error($ent));
?>


<div class="row">
    <div class="col-sm-12">
    <h4 class="page-header text-center"><pre>FORMULAIRE D'EDITION D'UN TRANSFERT </pre></h4> 

        <center>
            <form id="inscrip_client_form"enctype="multipart/form-data" action="index.php?page=<?php echo base64_encode('sfhpages/sfhtransfert/editer_transfert'); ?>
                  &pagecom=<?php echo NUM_PAGE + 1; ?>" class="form-signin" method="post" style="margin: 30px">
    <!--                    <select name="role" value=""class="form-control" required="" placeholder="Entrez votre fonction">
                            <option value="invite">invite</option>
                            <option value="administrateur">administrateur</option>  
                        </select><br><br>-->
                <input type="hidden" value="<?php echo $_GET['iduser']; ?>" name="iduser">
                <div class="row">
                    <div class="col-sm-6">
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
                                                <?php if ($rowmedecin["iduser"] == $_SESSION['formtransfert'][NUM_PAGE]["iduser"]) { ?> selected <?php } ?>>
                                            <?php echo $rowmedecin["nom"]; ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                       
                     
                       

                    


                      

                    </div>
                    <div class="col-sm-6">




                      


                      

                       

                        <div class="form-group" style="margin-left:15px;">
                            <label class="control-label" >Hopital</label>
                            <div class="inputGroupContainer">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-hospital-o"></i></span>
                                    <select name="idhopital" id="idhopital" class="validate[required] text-input form-control" required="">
                                        <option value="" selected="selected">- Choisissez un hopital-</option>
                                        <?php
                                        while ($rowhopital = mysqli_fetch_assoc($rslthopital)) {
                                            ?>
                                            <option value="<?php echo $rowhopital["idhopital"]; ?>"
                                                    <?php if ($rowhopital["idhopital"] == $_SESSION['formtransfert'][NUM_PAGE]["idhopital"]) { ?> selected <?php } ?>>
                                                <?php echo $rowhopital["nomh"]; ?></option>
                                            <?php
                                        }
                                        ?>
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