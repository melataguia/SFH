<div class="row">
    <div class="col-lg-12">

        <div class="panel panel-default"> 
            <!--            <div class="row ">-->
            <div class="panel-heading">
   
                <center><h4 style="font-weight: bold;">LISTE DES PRECRIPTIONS</h4></center>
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
                                <th>ID</th>
<!--                                <th>iduser</th>-->
<!--                                <th>Mon avatar</th>-->
<!--                                  <th>Medecin</th>-->
                                <th>Nom medecin</th>
                                

                                <th>Genre</th>
                                <th>Libelle </th>
                                <th>Date de prescription</th>

                                


                            </tr>




                        </thead>                    
                        <tfoot>
                            <tr>
                                <td colspan="4"><center style="font-weight: bold;">Nombre total de prescriptions</center></td>
                    <td colspan="1">
                            <?php
                            $nb = $ent->query("select count(idprescription) as nombre from prescription where iduser='{$_SESSION['iduser']}' ") or die(mysqli_error($ent));
                            $nbr = mysqli_fetch_assoc($nb);
                            echo'<div style="text-align: center;font-weight: bold;">', $nbr['nombre'], '</div>';
                            ?>
                        </td>
                        </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            lister_prescp($ent);
                            ?>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>


