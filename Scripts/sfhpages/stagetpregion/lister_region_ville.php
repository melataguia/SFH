<?php
if (isset($_REQUEST["idregion"])) {
    $id = $_REQUEST["idregion"];
    $rslt = $con->query("select * from region where idregion='".$id."'") or die(mysqli_error($con));
    $row = mysqli_fetch_assoc($rslt);
    ?>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <center> <h4>  Liste des villes d'une R&eacute;gions</h4> </center>
                    <div class="row ">
                        <a href="indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpregion/ajoutregion'); ?>"
                           class="btn btn-warning btn-sm pull-right"><i class="glyphicon glyphicon-plus"> </i></a>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover" id="">
                            <thead>
                                <tr class="btn-success">
                                    <th>Region</th>
                                    <th>Ville</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $nb = $con->query("select count(idregion) as nombre from ville where idregion='".$id."'")
                                        or die(mysqli_error_($con));
                                $nbr = mysqli_fetch_assoc($nb);
                                $sp = $nbr["nombre"];
                                ?>
                            <td rowspan="<?php echo $sp + 1; ?>">
                                <?php echo $row["nomR"]; ?>
                            </td>
                            <?php
                            $ville = $con->query("select * from ville where idregion='".$id."'")
                                    or die(mysqli_error($con));
                            while ($nom = mysqli_fetch_assoc($ville)) {
                                ?>
                                <tr>
                                    <td><?php echo $nom["nomV"]; ?></td>

                                </tr>
                             <?php
                             }?>
                                </tbody>
                                <tfoot>
                                <td><center>Nombre de villes de la region <?php echo $row["nomR"]; ?>
                                </center>
                                </td>
                                <td>
                                    <?php echo $sp;?>
                                </td>
                                </tfoot>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
     <?php
    }
    ?>