<div class="row">
    <div class="col-lg-12">

        <div class="panel panel-default"> 
            <!--            <div class="row ">-->
            <div class="panel-heading">
                
                <center><h4 style="font-weight: bold;">Mon profil</h4></center>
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
<!--                                <th>ID</th>-->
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
                               
                                <th>Opération</th>
                               


                            </tr>




                        </thead>                    
                        <tfoot>
                            <tr>
<!--                                <td colspan="9"><center style="font-weight: bold;">Nombre total de patient</center></td>-->
                        
                        </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            lister_patientm($ent);
                            ?>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>


