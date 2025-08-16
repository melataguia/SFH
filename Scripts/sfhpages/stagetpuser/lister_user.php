<div class="row">
    <div class="col-lg-12">

        <div class="panel panel-default"> 
            <!--            <div class="row ">-->
            <div class="panel-heading">
                <a href="indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpuser/ajouter_user'); ?>" class="btn btn-primary btn-sm pull-right"><i class="glyphicon glyphicon-plus"></i></a>
                <center><h4 style="font-weight: bold;">Liste des utilisateurs</h4></center>
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table tabale-striped table-bordered table-hover" id="dataTables-user">
                        <thead>
                            <tr class="btn-primary">
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Prenom</th>
                                <th>Role</th>
                                <th>Login</th>
                                <th>Etat</th>
                                <th>Date de creation</th>
                                <th>Operations</th>
                            </tr>
                        </thead>                    
                        <tfoot>
                            <tr>
                                <td colspan="6"><center style="font-weight: bold;">Nombre total d'utilisateurs</center></td>
                    <td colspan="2">
                        <?php $nb=$con->query('select count(iduser) as nombre from user') or die(mysqli_error($con));
                            $nbr=  mysqli_fetch_assoc($nb);
                            echo'<div style="text-align: center;font-weight: bold;">', $nbr['nombre'],'</div>' ;            
                          ?>
                    </td>
                        </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            lister_user($con);
                            ?>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>


