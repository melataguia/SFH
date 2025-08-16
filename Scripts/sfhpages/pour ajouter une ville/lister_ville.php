                       
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                Liste <small> des Villes</small>
                <?php
                if ((isset($_SESSION["login"])) && (isset($_SESSION["pass"])) && ($_SESSION["role"] == "administrateur")) {
                    ?>
                    <a href="indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpville/ajouter_ville') ?>" class="pull-right">
                        <img src="../reseausocialimage/process-icon-new.png" title="Nouveau" alt="Nouveau"></a>
                    <?php
                } else {
                    ?>
                    <a href="indexuser.php?page=<?php echo base64_encode('stagetppages/stagetpville/ajouter_ville') ?>" class="pull-right">
                        <img src="../" title="Nouveau" alt="Nouveau"></a>
                    <?php
                }
                ?>
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="dataTables-region">
                        <thead>
                            <tr class="btn-success">
                                <th>ID</th>
                                <th>ville</th>
                                <th>region</th>
                                <th>date</th>
                                <th>Op&eacute;ration</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            lister_ville($con);
                            ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>