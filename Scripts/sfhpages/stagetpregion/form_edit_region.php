
<div class="row">
    <div class="col-sm-12">
        <h4 class="page-header text-center">Formulaire de modification dune region </h4>  

        <form id="ajout_prod" name="formregione" enctype="multipart/form-data" method="post" action="indexadmin.php?page=<?php echo base64_encode('stagetppages/stagetpregion/edit_region'); ?>&pagecom=<?php echo NUM_PAGE + 1; ?>&idregion=<?php echo $_REQUEST["idregion"]; ?>">
            <input value="<?php echo $_SESSION['formregione'][NUM_PAGE]["idregion"]; ?>" type="hidden" name="idregion" id="idregion" />
 
            <div class="row">
                <div class="col-sm-6">
                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label">Code</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                <input value="<?php echo $_SESSION['formregione'][NUM_PAGE]["code"]; ?>" class="validate[required,custom[onlyLetterNumber]] text-input form-control" placeholder="Ex: CE,OU... " type="text" name="codee" id="code" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group" style="margin-left:15px;">
                        <label class="control-label" >Nom region</label>
                        <div class="inputGroupContainer">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                <input value="<?php echo $_SESSION['formregione'][NUM_PAGE]["region"]; ?>" class="validate[required,custom[textAvecApostroph]] text-input form-control" placeholder="Ex: Centre, OUEST, ..." type="text" name="regione" id="nom" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-sm-6">
                    <b style="color: red">Champs Obligatoires *</b>
                </div>
                <div class="col-sm-6">
                    <button type="submit" name="inspays" class="btn btn-success"><i class="glyphicon glyphicon-check"></i> Modifier</button>
                    <button type="reset" class="btn btn-danger"><i class="glyphicon glyphicon-remove"></i> Effacer</button>
                    <a href="javascript:history.go(-1)" class="btn btn-warning"><i class="glyphicon glyphicon-backward"></i> Quitter</a>
                </div>
            </div>
        </form>
    </div>
</div> 


<script type="text/javascript">
    $(document).ready(function () {
        // Generate a simple captcha
        function randomNumber(min, max) {
            return Math.floor(Math.random() * (max - min + 1) + min);
        }
        ;
        $('#captchaOperation').html([randomNumber(1, 100), '+', randomNumber(1, 200), '='].join(' '));
        
        //recupération de l'ID de la region (le champ caché)
        var idregion = document.getElementById('idregion').value;
        //ajout_prod c'et l'ID du formulaire
        $('#ajout_prod').bootstrapValidator({
//        live: 'disabled',
            message: 'Cette valeur est invalide', //afiche l'erreur globale
            feedbackIcons: {
                valid: 'glyphicon glyphicon-ok', // le style d'affichage quand le champ est ok
                invalid: 'glyphicon glyphicon-remove', //le style d'affichage quand le champ n'est pas bien renseigner
                validating: 'glyphicon glyphicon-refresh' //le style d'affichage lord de la saisie
            },
            fields: {
                codee: { //le name du champ à tester
                    validators: {
                        notEmpty: { 
                            message: 'Le code de la region est obligatoire'
                        },
                    stringLength: {
                        min: 1,
                        max: 5,
                        message: 'Le code de la region doit etre entre 1 et 5 characteres de long'
                    },
                    regexp: {
                        regexp: /^[a-zA-Z0-9]+$/,
                        message: 'Le code de la region peut contenir seulement les lettres de l\'alphabet et les chiffres'
                    },
                        remote: {
                            type: 'POST',
                            data: {idregion: idregion},//passer l'ID en parametre a ajax
                            dataType: 'json',
                            url: './stagetppages/stagetpregion/remoteformvalidationregion.php', //chemin vers le fichier de validation ajax
                            message: 'Le code doit etre unique'
                        }
                    }
                },
                regione: {
                    validators: {
                        notEmpty: {
                            message: 'Le nom de la region est obligatoire'
                        },
                        remote: {
                            type: 'POST',
                            data: {idregion: idregion},//passer l'ID en parametre a ajax
                            dataType: 'json',
                            url: './stagetppages/stagetpregion/remoteformvalidationregion.php',
                            message: 'Le nom doit etre unique'
                        }
                    }
                }
            }
        });

        // Validate the form manually
//    $('#validateBtn').click(function() {
//        $('#ajout_prod').bootstrapValidator('validate');
//    });
//
//    $('#resetBtn').click(function() {
//        $('#ajout_prod').data('bootstrapValidator').resetForm(true);
//    });
    });
</script>