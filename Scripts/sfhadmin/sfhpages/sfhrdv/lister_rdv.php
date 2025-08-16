<div class="row">
    <div class="col-lg-12">

        <div class="panel panel-default"> 
            <!--            <div class="row ">-->
            <div class="panel-heading">
                <a href="index2.php?page=<?php echo base64_encode('sfhpages/sfhrdv/ajouter_rdv'); ?>" class="btn btn-primary btn-sm pull-right"><i class="glyphicon glyphicon-plus">Prendre un rdv</i></a>
                <center><h4 style="font-weight: bold;">Mes rendez vous</h4></center>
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
                                <th>idRdv</th>
<!--                                <th>iduser</th>-->
                                <th>Avatar</th>
                                <th>Motif</th>
<!--                                  <th>Medecin</th>-->
                                <th>Date du rendez-vous</th>
                                

                                <th>Date de la demande</th>
                                

                                <th>Operations</th>


                            </tr>




                        </thead>                    
                        <tfoot>
                            <tr>
                                <td colspan="5"><center style="font-weight: bold;">Nombre total de rendez vous</center></td>
                    <td colspan="1">
                            <?php
                            $nb = $ent->query("select count(idRdv) as nombre from rendezvous where iduser='{$_SESSION['iduser']}' ") or die(mysqli_error($ent));
                            $nbr = mysqli_fetch_assoc($nb);
                            echo'<div style="text-align: center;font-weight: bold;">', $nbr['nombre'], '</div>';
                            ?>
                        </td>
                        </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            lister_rdv($ent);
                            ?>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>


