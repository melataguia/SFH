
<?php
session_start();
if (empty($_SESSION['timeout']) or time() >= $_SESSION['timeout']) {
    session_destroy();
    header('Location:../index1.php');
}
$_SESSION['timeout'] = time() + 30 * 3600;
?>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="">
        <meta name="author" content="HEALTH CENTRE">
        <meta name="keyword" content="HEALTH CENTRE, Bootstrap, Admin, Template, Theme, Responsive, Fluid, Retina">
        <title>HC - ADMIN</title>

        <!-- Favicons -->
        <link href="img/calibre.jpg" rel="icon" class="img-circle">
        <!--  pour la validation des formulaires -->

        <link rel="stylesheet" href="sfhplugins/bootstrapvalidator/css/bootstrapValidator.min.css">
        <link rel="stylesheet" href="sfhplugins/bootstrapvalidator/css/bootstrapValidator.css">  
        <script src="js/jquery-2.0.3.min.js"></script>
        <link href="img/apple-touch-icon.png" rel="apple-touch-icon"

        <!-- Bootstrap core CSS -->
        <link href="lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
        <!--  pour la recherche -->
        <link rel="stylesheet" type="text/css" href="sfhplugins/dataTables/dataTables.bootstrap.css" >
        <link rel="stylesheet" type="text/css" href="sfhplugins/dataTables/responsive.bootstrap.min.css" >



        <!--external css-->
        <link href="lib/font-awesome/css/font-awesome.css" rel="stylesheet" />
        <link rel="stylesheet" type="text/css" href="css/zabuto_calendar.css">
        <link rel="stylesheet" type="text/css" href="lib/gritter/css/jquery.gritter.css" />
        <!-- Custom styles for this template -->
        <link rel="stylesheet" type="text/css" href="../css/stylo.css">
        <link href="css/style-responsive.css" rel="stylesheet">
        <script src="lib/chart-master/Chart.js"></script>
        <script src="../js/script.js"></script>

        <link rel="stylesheet" type="text/css" href="css/style.css">
        <link rel="stylesheet" type="text/css" href="css/stylo.css">


        <!-- =======================================================
          Template Name: SFH
          Template URL: https://templatemag.com/SFH-bootstrap-admin-template/
          Author: TemplateMag.com
          License: https://templatemag.com/license/
        ======================================================= -->
    </head>
    <?php
    include('connexion.php');
    include('sfhpages/fonction.php');
    ?>    

    <body>
        <?php
        if ((!($_SESSION["login"])) || (!$_SESSION["password"])) {  // oblige l'utilisateur à se connecter avant d'accéder à cette page, confert www.facebook/photos.php 
            header('location:../index1.php');
        }
        ?>
        <section id="container">
            <!-- **********************************************************************************************************************************************************
                TOP BAR CONTENT & NOTIFICATIONS
                *********************************************************************************************************************************************************** -->
            <!--header start-->
            <header class="header black-bg">
                <div class="sidebar-toggle-box">
                    <div class="fa fa-bars tooltips" data-placement="right" data-original-title="Toggle Navigation"></div>
                </div>
                <!--logo start-->
                <a href="#" class="logo"><b>HEALTH<span>CENTRE</span></b></a> <span style="color:#fff; font-weight:bold; text-align: center;">
                </span>

                <!--logo end-->
                <div class="nav notify-row" id="top_menu">
                    <!--  notification start -->
                    <ul class="nav top-menu">
                        <!-- settings start -->
                        <li class="dropdown pull-right" style="top: 20px; position: absolute; right: 2px;">
                            <a data-toggle="dropdown" class="dropdown-toggle" href="index.php#">
                                <i class="fa fa-tasks"></i>
                                <span id="parametre" class="badge bg-theme">Paramètres</span>
                            </a>
                            <ul class="dropdown-menu extended tasks-bar">
                                <div class="notify-arrow notify-arrow-green"></div>
                                <li>
                                    <p class="green">Option</p>
                                </li>
                                <li>
                                    <a href="#">
                                        <div class="task-info">
                                            <div class="desc"><a href="index2.php?page=<?php echo base64_encode('sfhpages/sfhpatient/lister_patientm'); ?>">Modifier mon profil</a></div>
                                            <!--                                            <div class="percent">40%</div>-->
                                        </div>
                                        <!--                                        <div class="progress progress-striped">
                                                                                    <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 40%">
                                                                                        <span class="sr-only">40% Complete (success)</span>
                                                                                    </div>
                                                                                </div>-->
                                    </a>
                                </li>
                                <li>

                                </li>

                                <!--                                <li>
                                                                    <a href="index.php#">
                                                                        <div class="task-info">
                                                                            <div class="desc">Payments Sent</div>
                                                                            <div class="percent">70%</div>
                                                                        </div>
                                                                        <div class="progress progress-striped">
                                                                            <div class="progress-bar progress-bar-danger" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" style="width: 70%">
                                                                                <span class="sr-only">70% Complete (Important)</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </li>-->
                                <li class="external">
                                <li><a href="../index1.php?lock" class="pull-right btn btn-danger" style="margin-top: 15px; color:black;" ><i id="deconnect" class="fa fa-power-off"></i> Deconnexion </a></li>

                        </li>
                    </ul>
                    </li>
                    <!-- settings end -->
                    <!-- inbox dropdown start-->

                    <!-- inbox dropdown end -->
                    <!-- notification dropdown start-->
                    <li id="header_notification_bar" class="dropdown"style="top: 20px; position: absolute; right: 100px;" >
                        <a data-toggle="dropdown" class="dropdown-toggle" href="index.php#">
                            <i class="fa fa-bell-o"></i>
                            <span class="badge bg-warning">2</span>
                        </a>
                        <ul class="dropdown-menu extended notification">
                            <div class="notify-arrow notify-arrow-yellow"></div>
                            <li>
                                <p class="yellow">Vous avez 2 nouvelles notifications</p>
                            </li>
                            <span>Bienvenue <?php echo $_SESSION ["login"];
        ?> </span>



                            <li>
                                <a href="#">
                                    <span class="label label-danger"><i class="fa fa-bolt"></i></span>
                                    Faites vous consulter chez nous.
                                    <span class="small italic"></span>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <span class="label label-warning"><i class="fa fa-bell"></i></span>
                                    Votre sante notre priorite.
                                    <span class="small italic"></span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <!-- notification dropdown end -->
                    </ul>
                    <!--  notification end -->
                    <span class="pull-right"><a href="index2.php" class="logo"> <b>PA<span>TIE</span>NT</b></a></span>
                </div>
                <div class="top-menu">
                    <ul class="nav pull-right top-menu">
                    </ul>
                </div>
            </header>

            <!--header end-->
            <!-- **********************************************************************************************************************************************************
                MAIN SIDEBAR MENU
                *********************************************************************************************************************************************************** -->
            <!--sidebar start-->

            <aside>
                <div id="sidebar" class="nav-collapse ">
                    <!-- sidebar menu start-->
                    <ul class="sidebar-menu" id="nav-accordion">
                        <p class="centered"><img src="img/calibre.jpg" class="img-circle" width="80"></a></p>
                        <h5 class="centered"><span>Bienvenue <?php echo $_SESSION ["login"];
        ?> </span></h5>
                        <li class="mt">
                             <a class="active" href="index2.php?page=<?php echo base64_encode('sfhpages/accueil'); ?>">
                                <i class="fa fa-dashboard"></i>
                                <span>HEALTH CENTRE</span>
                            </a>
                        </li>



                         <li class="sub-menu">
                            <a href="javascript:;">
                                <i class="fa fa-envelope"></i>
                                <span>Accueil et Orientation</span>
                            </a>
                            <ul class="sub">
                                <li><a href="../bot.php"> Chatbot</a></li>

                        
                            </ul>
                        </li>


                        <li class="sub-menu">
                            <a href="javascript:;">
                                <i class="fa fa-tasks"></i>
                                <span>Paie</span>
                            </a>
                            <ul class="sub">
                                <li><a href="index2.php?page=<?php echo base64_encode('sfhpages/sfhpaie/ajouter_paie'); ?>"> Mode de paiement</a></li>

                        
                            </ul>
                        </li>

                        <li class="sub-menu">
                            <a href="javascript:;">
                                <i class="fa fa-desktop"></i>
                                <span>Gérer Dossier médical</span>
                            </a>
                            <ul class="sub">
                                <li><a href="index2.php?page=<?php echo base64_encode('sfhpages/sfhdm/lister_dm'); ?>">Consulter dossier médical</a></li>
                                <li><a href="index2.php?page=<?php echo base64_encode('sfhpages/sfhdm/ajouter_dm'); ?>">Ajouter dossier médical</a></li>
                            </ul>
                        </li>
                        
                        <li class="sub-menu">
                            <a href="javascript:;">
                                <i class="fa fa-tasks"></i>
                                <span>Hopitaux</span>
                            </a>
                            <ul class="sub">
                                 <li><a href="index2.php?page=<?php echo base64_encode('sfhpages/sfhpatient/lister_hopitalp'); ?>"> Consultez nos hopitaux</a></li>
                                  <li><a href="index2.php?page=<?php echo base64_encode('sfhpages/sfhpatient/lister_medecinp'); ?>">Consultez nos médecins</a></li>
                                <li><a href="index2.php?page=<?php echo base64_encode('sfhpages/sfhpatient/lister_transfertp'); ?>"> Médecins exerçant dans un hôpital</a></li>

                        
                            </ul>
                        </li>
                        <li class="sub-menu">
                            <a href="javascript:;">
                                <i class="fa fa-tasks"></i>
                                <span>Rendez-vous</span>
                            </a>
                            <ul class="sub">
                                <li><a href="index2.php?page=<?php echo base64_encode('sfhpages/sfhrdv/lister_rdv'); ?>"> Mes rendez-vous</a></li>

                                <li><a href="index2.php?page=<?php echo base64_encode('sfhpages/sfhrdv/ajouter_rdv'); ?>">Prendre un rendez-vous</a></li>
                            </ul>
                        </li>
                        
                         <li class="sub-menu">
                            <a href="javascript:;">
                                <i class="fa fa-tasks"></i>
                                <span>Mes prescriptions</span>
                            </a>
                            <ul class="sub">
                                <li><a href="index2.php?page=<?php echo base64_encode('sfhpages/sfhpresc/lister_prescp'); ?>"> Consulter prescription</a></li>

                        
                            </ul>
                        </li>
                        

                         


                         <li class="sub-menu">
                            <a href="javascript:;">
                                <i class="fa fa-tasks"></i>
                                <span>Pharmacies proches</span>
                            </a>
                            <ul class="sub">
                                <li><a href="lifescare/Acceuil1.php?page=<?php echo base64_encode('sfhpages/sfhpresc/lister_prescp'); ?>">Rechercher pharmacie</a></li>

                        
                            </ul>
                        </li>
                        
                        


                        <li>
                            <a href="sfhpages/Chatapp/index.php">
                                <i class="fa fa-envelope"></i>
                                <span>Discussion Interne</span>
                                <span class="label label-theme pull-right mail-info"></span>
                            </a>
                        </li>



                    </ul>
                    <!-- sidebar menu end-->
                </div>


            </aside>
            <section id="main-content">
                <section class="wrapper">
                    <div class="col-sm-12" style=";">
                        <div class="alert alert-block alert-success alertaddregionok" style="display:none">
                            bravo enregistrement effectu&eacute; avec success !
                        </div>
                        <div class="alert alert-block alert-danger alertaddregionko" style="display:none">
                            redondence veuillez v&eacute;rifier vos informations !
                        </div>
                        <div class="alert alert-block alert-success alertaddbon" style="display:none">
                            Enregistrement ok !
                        </div>
                        <div class="alert alert-block alert-danger alertaddprdtmauv" style="display:none">
                            Cette d&eacute;signation existe d&eacute;j&agrave; !
                        </div>
                        <div class="alert alert-block alert-success alerteditbon" style="display:none">
                            Mise a jour OK !
                        </div>
                        <div class="alert alert-block alert-danger alertaddcatmauv" style="display:none">
                            Ce code ou ce libelle existe d&eacute;j&agrave; !
                        </div>
                        <div class="alert alert-block alert-warning alertidentinco" style="display:none">
                            Identifiants Incorrectes !
                        </div>
                        <div class="alert alert-block alert-danger alertpageintrouv" style="display:none">
                            Pages Introuvable !
                        </div>
                        <div class="alert alert-block alert-danger alertadddejacon" style="display:none">
                            Connecte !
                        </div>
                        <div class="alert alert-block alert-danger alertaddregion" style="display:none">
                            Objet non existant en session !
                        </div>
                        <div class="alert alert-block alert-success alertmodifbon" style="display:none">
                            Mise a jour OK !
                        </div>
                        <div class="alert alert-block alert-danger alertaddnull" style="display:none">
                            Le formulaire est vide !
                        </div>
                        <div class="alert alert-block alert-success alerttranfbon" style="display:none">
                            Actions transfn&eacute;r&eacute;es avec succes !
                        </div>
                        <div class="alert alert-block alert-success alertzangue" style="display:none">
                            suppression effectu&eacute; avec succes !
                        </div>
                        <div class="alert alert-block alert-danger alertformvide" style="display:none">
                            Le formulaire est vide !
                        </div>
                        <div class="row ">
                        <a href="javascript:history.go(-1)" class="btn btn-info btn-sm pull-left">Pr&eacute;cedant</a>
                    </div>
                        
                        <?php
// très très important, confert toys shop
                        if (isset($_REQUEST["page"])) {
                            $page = base64_decode($_REQUEST["page"]) . ".php"; // encode pour crypter le lien pour qu'il ne s'affiche pas en clair dans notre 
                            if (file_exists($page)) {
                                include($page);
                            } else {
                                echo "page non disponible";
                            }
                        } else {
                            include('sfhpages/accueil.php');
                        }
                        ?>

                    </div> 

                </section>
            </section>





            <!--sidebar end-->
            <!-- **********************************************************************************************************************************************************
                MAIN CONTENT
                *********************************************************************************************************************************************************** -->
            <!--main content start-->

            <!--main content end-->
            <!--footer start-->
            <!--    <footer class="site-footer">
                  <div class="text-center">
                    <p>
                      &copy; Copyrights <strong>SFH</strong>. All Rights Reserved
                    </p>
                    <div class="credits">
                      
                        You are NOT allowed to delete the credit link to TemplateMag with free version.
                        You can delete the credit link only if you bought the pro version.
                        Buy the pro version with working PHP/AJAX contact form: https://templatemag.com/SFH-bootstrap-admin-template/
                        Licensing information: https://templatemag.com/license/
                      
                      Created with SFH template by <a href="https://templatemag.com/">TemplateMag</a>
                    </div>
                    <a href="index.php#" class="go-top">
                      <i class="fa fa-angle-up"></i>
                      </a>
                  </div>
                </footer>-->
            <!--footer end-->
        </section>
        <!-- js placed at the end of the document so the pages load faster -->
        <script src="lib/jquery/jquery.min.js"></script>

        <!-- lien des scripts pour la recherche -->
        <script src="js/jquery-2.0.3.min.js"></script>
        <script src="sfhplugins/dataTables/jquery.dataTables.js"></script>
        <script src="sfhplugins/dataTables/dataTables.bootstrap.js"></script>
        <script src="sfhplugins/dataTables/dataTables.responsive.min.js"></script>


        <!-- validation des formulaires -->
        <script src="sfhplugins/bootstrapvalidator/js/bootstrapValidator.js"></script>
        <script src="sfhplugins/bootstrapvalidator/js/bootstrapValidator.min.js"></script>
        <script src="sfhplugins/bootstrapvalidator/js/language/fr_FR.js"></script>
        <script src="sfhplugins/datepicker/js/bootstrap-datepicker.js"></script>
        <script src="sfhjs/script.js"></script>




        <script src="lib/bootstrap/js/bootstrap.min.js"></script>
        <script class="include" type="text/javascript" src="lib/jquery.dcjqaccordion.2.7.js"></script>
        <script src="lib/jquery.scrollTo.min.js"></script>
        <script src="lib/jquery.nicescroll.js" type="text/javascript"></script>
        <script src="lib/jquery.sparkline.js"></script>
        <!--common script for all pages-->
        <script src="lib/common-scripts.js"></script>
        <script type="text/javascript" src="lib/gritter/js/jquery.gritter.js"></script>
        <script type="text/javascript" src="lib/gritter-conf.js"></script>
        <!--script for this page-->
        <script src="lib/sparkline-chart.js"></script>
        <script src="lib/zabuto_calendar.js"></script>
        <!-- script pour la recherche -->
        <script>

            $(document).ready(function () {
                $('.mydatatable').dataTable();
            });
        </script>

        <script type="application/javascript">
            $(document).ready(function() {
            $("#date-popover").popover({
            html: true,
            trigger: "manual"
            });
            $("#date-popover").hide();
            $("#date-popover").click(function(e) {
            $(this).hide();
            });

            $("#my-calendar").zabuto_calendar({
            action: function() {
            return myDateFunction(this.id, false);
            },
            action_nav: function() {
            return myNavFunction(this.id);
            },
            ajax: {
            url: "show_data.php?action=1",
            modal: true
            },
            legend: [{
            type: "text",
            label: "Special event",
            badge: "00"
            },
            {
            type: "block",
            label: "Regular event",
            }
            ]
            });
            });

            function myNavFunction(id) {
            $("#date-popover").hide();
            var nav = $("#" + id).data("navigation");
            var to = $("#" + id).data("to");
            console.log('nav ' + nav + ' to: ' + to.month + '/' + to.year);
            }

        </script>

    </body>

</html>
