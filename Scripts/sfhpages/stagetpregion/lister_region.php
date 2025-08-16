<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                Liste <small> des R&eacute;gions </small> 
                <div class="row ">
<!--                    <a href="indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpregion/ajoutregion'); ?>"
                       class="btn btn-warning btn-sm pull-right">AJOUTER</a>-->
                    <a href="indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpregion/ajoutregion'); ?>"
                       class="btn btn-warning btn-sm pull-right"><i class="glyphicon glyphicon-plus"> </i></a>
                </div>
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="dataTables-region">
                        <thead>
                            <tr class="btn-success">
                                <th>ID</th>
                                <th>Code</th>
                                <th>Date</th>
                                <th>Region</th>
                                <th>Nbres de villes</th>
                                <th>Op&eacute;ration</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            lister_region($con);
                            ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
