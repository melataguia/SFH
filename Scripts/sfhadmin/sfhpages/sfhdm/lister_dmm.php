<div class="row">
    <div class="col-lg-12">

        <div class="panel panel-default"> 
            <!--            <div class="row ">-->
            <div class="panel-heading">
                
                <center><h4 style="font-weight: bold;">DOSSIERS MEDICAUX </h4></center>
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
                               
                                <th>Avatar patient</th>
                                 
                                <th>Sexe</th>
                           
                                <th>GroupeSanguin</th>
                                <th>Facteur Rhésus</th>
                                <th>Age</th>
                                <th>Taille</th>
                                <th>Poids</th>
                                <th>Allergies</th>
                                <th>Maladie</th>
                                <th>Plainte</th>
                                <th>Diagnostic</th>
                                <th>Date Enreg</th>
                                <th>OPERATIONS</th>
                                

                               
                                


                            </tr>




                        </thead>                    
                        <tfoot>
                            <tr>
                                <td colspan="14">Dossier médical du patient</td>
                                    
                        <td colspan="1"> 
                            <?php
                            $nb = $ent->query("select count(iddossierMedical) as nombre from dossiermedical  ") or die(mysqli_error($ent));
                            $nbr = mysqli_fetch_assoc($nb);
                            echo'<div style="text-align: center;font-weight: bold;">', $nbr['nombre'], '</div>';
                            ?>
                        </td>
                        </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            lister_dmm($ent);
                            ?>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>


