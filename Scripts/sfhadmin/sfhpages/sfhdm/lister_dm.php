<div class="row">
    <div class="col-lg-12">

        <div class="panel panel-default"> 
            <!--            <div class="row ">-->
            <div class="panel-heading">
                <a href="index2.php?page=<?php echo base64_encode('sfhpages/sfhdm/ajouter_dm'); ?>" class="btn btn-primary btn-sm pull-right"><i class="glyphicon glyphicon-plus">Ajouter un DM</i></a>
                <center><h4 style="font-weight: bold;">MON CARNET</h4></center>
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                     <div class="imprimer">  <!-- pour imprimer -->   
                        <button id="impression" name="impression"   class="btn-success btn-sm" value="Imprimer" type="submit" onclick="imprimer_page()" ><i class="fa fa-print ">Imprimer</i></button>
                        
                    </div>
                    <script type="text/javascript">
                        function imprimer_page(){
                            window.print();
                        }
                    </script>
                    
                    <table class="mydatatable table tabale-striped table-bordered table-hover" id="dataTables-user">
                        <thead>
                            <tr class="btn-primary">
                                
                                <th>Avatar</th>
                          
                                <th>GroupeSanguin</th>
                                <th>Facteur Rhésus</th>
<!--                                <th>Age</th>-->
<!--                                <th>Taille</th>-->
                                <th>Poids</th>
                                <th>Allergies</th>
                                <th>Maladie</th>
                                <th>Plaintes</th>
                                 <th>Analyse du medecin</th>
                               
<!--                                <th>Sexe</th>-->
<!--                                <th>Telephone</th>-->
<!--                                <th>Date de Naissance</th>-->
                            

                                <th>Date Enreg</th>

                      
                            </tr>




                        </thead>                    
                        <tfoot>
                            <tr>
                                <td colspan="9">Mon carnet</td>    
                        <td colspan="1">
                            <?php
                            $nb = $ent->query("select count(iddossierMedical) as nombre from dossiermedical where iduser='{$_SESSION['iduser']}'") or die(mysqli_error($ent));
                            $nbr = mysqli_fetch_assoc($nb);
                            echo'<div style="text-align: center;font-weight: bold;">', $nbr['nombre'], '</div>';
                            ?>
                        </td>
                        </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            lister_dm($ent);
                            ?>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>


