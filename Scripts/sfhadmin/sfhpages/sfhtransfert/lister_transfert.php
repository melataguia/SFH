<div class="row">
    <div class="col-lg-12">

        <div class="panel panel-default"> 
            <!--            <div class="row ">-->
            <div class="panel-heading">
                <a href="index.php?page=<?php echo base64_encode('sfhpages/sfhtransfert/ajouter_transfert'); ?>" class="btn btn-primary btn-sm pull-right"><i class="glyphicon glyphicon-plus">Tranférer un médecin</i></a>
                <center><h4 style="font-weight: bold;">Liste des transferts</h4></center>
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
                                <th>idhopital</th>
<!--                                <th>iduser</th>-->
                                <th>Nom</th>
                                <th>Prenom</th>
                                <th>Fonction</th>
                                
                                <th>Hopital</th>

<!--                                <th>Prenom</th>-->

                                <th>Operations</th>


                            </tr>




                        </thead>                    
                        <tfoot>
                            <tr>
                                <td colspan="5"><center style="font-weight: bold;">Nombre total de transfert</center></td>
                    <td colspan="1">
                            <?php
                            $nb = $ent->query("select count(idhopital) as nombre from medecinhopital  ") or die(mysqli_error($ent));
                            $nbr = mysqli_fetch_assoc($nb);
                            echo'<div style="text-align: center;font-weight: bold;">', $nbr['nombre'], '</div>';
                            ?>
                        </td>
                        </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            lister_transfert($ent);
                            ?>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>


