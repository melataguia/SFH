<div class="row">
    <div class="col-lg-12">

        <div class="panel panel-default"> 
            <!--            <div class="row ">-->
            <div class="panel-heading">
                
                <center><h4 style="font-weight: bold;">Liste des Medecins</h4></center>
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
                               <th>Sexe</th>
<!--                                <th>Telephone</th>-->
<!--                                <th>Date de Naissance</th>-->
                                
                                <th>Pays</th>


                                <th>Fonction</th>
                                <th>Etablissement frequente</th> 
                                <th>nombre d'annee de service</th>

                                <th>Date Prise Service</th>

                                <th>Etat</th>
                                


                            </tr>




                        </thead>                    
                        <tfoot>
                            <tr>
                                <td colspan="8"><center style="font-weight: bold;">Nombre total de medecins</center></td>
                        <td colspan="1">
                            <?php
                            $nb = $ent->query("select count(iduser) as nombre from utilisateur where role= 'medecin' ") or die(mysqli_error($ent));
                            $nbr = mysqli_fetch_assoc($nb);
                            echo'<div style="text-align: center;font-weight: bold;">', $nbr['nombre'], '</div>';
                            ?>
                        </td>
                        </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            lister_medecinp($ent);
                            ?>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>


