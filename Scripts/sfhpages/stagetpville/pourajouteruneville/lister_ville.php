<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                Liste <small> des Villes</small>
                <a href="indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpville/pourajouteruneville/ajouter_ville') ?>" class="pull-right">Ajouter</a>
                    <?php
                ?>
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="dataTables-ville">
                        <thead>
                            <tr class="btn-success">
                                <th>ID</th>
                                <th>Libelle</th>
                                <th>Region</th>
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