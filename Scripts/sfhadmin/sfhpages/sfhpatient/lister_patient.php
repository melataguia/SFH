<div class="row">
    <div class="col-lg-12">

        <div class="panel panel-default"> 
            <!--            <div class="row ">-->
            <div class="panel-heading">
                <a href="../../../inscription.php?page=<?php echo base64_encode('inscriptionpatient/ajouter_patient'); ?>" ></a>
                <center><h4 style="font-weight: bold;">Liste des patients</h4></center>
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
                               
                                <th>Nom</th>
                           <th>Prenom</th>
                                <th>Email</th>
<!--                                <th>Sexe</th>-->
                            <th>Telephone</th>
<!--                                <th>Date de Naissance</th>-->
                                <th>Login</th>
                                <th>Password</th>
<!--                                <th>Pays</th>-->
                                
                               
                                
                                <th>Date Enreg</th>
                               
                                <th>Etat</th>
                                <th>Operations</th>


                            </tr>




                        </thead>                    
                        <tfoot>
                            <tr>
                                <td colspan="9"><center style="font-weight: bold;">Nombre total de patient</center></td>
                        <td colspan="1">
                            <?php
                            $nb = $ent->query("select count(iduser) as nombre from utilisateur where role='patient' ") or die(mysqli_error($ent));
                            $nbr = mysqli_fetch_assoc($nb);
                            echo'<div style="text-align: center;font-weight: bold;">', $nbr['nombre'], '</div>';
                            ?>
                        </td>
                        </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            lister_patient($ent);
                            ?>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>


