
<?php
session_start();

if (empty($_SESSION['timeout']) or time() >= $_SESSION['timeout']) {
    session_destroy();
    header('Location:../index1.php');
}
$_SESSION['timeout'] = time() + 30 * 60;
?>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="">
        <meta name="author" content="HEALTH CENTRE">
        <meta name="keyword" content="HEALTH CENTRE, Bootstrap, Admin, Template, Theme, Responsive, Fluid, Retina">
        <title>SFH - ADMIN</title>

        <!-- Favicons -->
        <link href="img/calibre.jpg" rel="icon" class="img-circle">
          <!--  pour la validation des formulaires -->
          
        <link rel="stylesheet" href="sfhplugins/bootstrapvalidator/css/bootstrapValidator.min.css">
        <link rel="stylesheet" href="sfhplugins/bootstrapvalidator/css/bootstrapValidator.css">  
        <script src="js/jquery-2.0.3.min.js"></script>
        <!--  <link href="img/apple-touch-icon.png" rel="apple-touch-icon">-->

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
         <a href="index.php" class="logo"><b>HEALTH<span>CENTRE</span></b></a> <span style="color:#fff; font-weight:bold; text-align: center;">
                
                <!--logo end-->
                <div class="nav notify-row" id="top_menu">
                    <!--  notification start -->
                    <ul class="nav top-menu">
                        <!-- settings start -->
                        <li class="dropdown pull-right" style="top: 20px; position: absolute; right: 2px;">
                            <a data-toggle="dropdown" class="dropdown-toggle" href="index.php#">
                                <i class="fa fa-tasks"></i>
                                <span class="badge bg-theme">Paramètres</span>
                            </a>
                            <ul class="dropdown-menu extended tasks-bar">
                                <div class="notify-arrow notify-arrow-green"></div>
                                <li>
                                    <p class="green">Option</p>
                                </li>
                                <li>
                                    <a href="#">
                                        <div class="task-info">
                                            <div class="desc">Modifier votre profil</div>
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
                                    <li><a href="../index1.php?lock" class="pull-right btn btn-danger" style="margin-top: 15px; color:black;" ><i class="fa fa-power-off"></i> Deconnexion </a></li>
              
                                </li>
                            </ul>
                        </li>
                        <!-- settings end -->
                        <!-- inbox dropdown start-->
                        <li id="header_inbox_bar" class="dropdown">
                            <a data-toggle="dropdown" class="dropdown-toggle" href="index.php#">
                                <i class="fa fa-envelope-o"></i>
                                <span class="badge bg-theme">5</span>
                            </a>
                            <ul class="dropdown-menu extended inbox">
                                <div class="notify-arrow notify-arrow-green"></div>
                                <li>
                                    <p class="green">Vous avez 05 nouveaux messages</p>
                                </li>
                                <li>
                                    <a href="index.php#">
                                        <span class="photo"><img alt="avatar" src="img/ui-zac.jpg"></span>
                                        <span class="subject">
                                            <span class="from">Zac Snider</span>
                                            <span class="time">maintenant</span>
                                        </span>
                                        <span class="message">
                                            Salut, tout marche bien?
                                        </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="index.php#">
                                        <span class="photo"><img alt="avatar" src="img/ui-divya.jpg"></span>
                                        <span class="subject">
                                            <span class="from">Divya Manian</span>
                                            <span class="time">40 mins.</span>
                                        </span>
                                        <span class="message">
                                            Salut, I j'aimerais bien votre aide svp.
                                        </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="index.php#">
                                        <span class="photo"><img alt="avatar" src="img/ui-danro.jpg"></span>
                                        <span class="subject">
                                            <span class="from">Dan Rogers</span>
                                            <span class="time">2 hrs.</span>
                                        </span>
                                        <span class="message">
                                            J'aime HEALTH CENTRE.
                                        </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="index.php#">
                                        <span class="photo"><img alt="avatar" src="img/ui-sherman.jpg"></span>
                                        <span class="subject">
                                            <span class="from">Dj Sherman</span>
                                            <span class="time">4 hrs.</span>
                                        </span>
                                        <span class="message">
                                            SVP, Repondez moi.
                                        </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="index.php#">Voir tout les messages</a>
                                </li>
                            </ul>
                        </li>
                        <!-- inbox dropdown end -->
                        <!-- notification dropdown start-->
                        <li id="header_notification_bar" class="dropdown">
                            <a data-toggle="dropdown" class="dropdown-toggle" href="index.php#">
                                <i class="fa fa-bell-o"></i>
                                <span class="badge bg-warning">2</span>
                            </a>
                            <ul class="dropdown-menu extended notification">
                                <div class="notify-arrow notify-arrow-yellow"></div>
                                <li>
                                    <p class="yellow">Vous  avez 7 nouvelles notifications</p>
                                </li>
                                
        ?> </span>
                                <li>
                                    <a href="index.php#">
                                        <span class="label label-danger"><i class="fa fa-bolt"></i></span>
                                        Serveur fonctionnel.
                                        <span class="small italic">4 mins.</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="index.php#">
                                        <span class="label label-warning"><i class="fa fa-bell"></i></span>
                                        La memoire #2 ne repond pas.
                                        <span class="small italic">30 mins.</span>
                                    </a>
                                </li>
                               
                              
                                <li>
                                    <a href="index.php#">Voir toutes les notifications</a>
                                </li>
                            </ul>
                        </li>
                        <!-- notification dropdown end -->
                        <span class="pull-right"><a href="index.php" class="logo"> <b>ADMI<span>NISTRA</span>TEUR</b></a></span>
                    </ul>
                    <!--  notification end -->
                    
                   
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
                            <a class="active" href="index.php?page=<?php echo base64_encode('sfhpages/accueil'); ?>">
                                <i class="fa fa-dashboard"></i>
                                

                                <span>HEALTH CENTRE</span>
                            </a>
                        </li>
                        <li class="sub-menu">
                            <a href="javascript:;">
                                <i class="fa fa-desktop"></i>
                                <span>Gérer hôpital</span>
                            </a>
                            <ul class="sub">
                                <li><a href="index.php?page=<?php echo base64_encode('sfhpages/sfhhopital/lister_hopital'); ?>">Consulter hôpital</a></li>
                                <li><a href="index.php?page=<?php echo base64_encode('sfhpages/sfhhopital/ajouter_hopital'); ?>">Ajouter hôpital</a></li>

                            </ul>
                        </li>
                        <li class="sub-menu">
                            <a href="javascript:;">
                                <i class="fa fa-cogs"></i>
                                <span>Gérer médecins</span>
                            </a>
                            <ul class="sub">
                                <li><a href="index.php?page=<?php echo base64_encode('sfhpages/sfhmedecin/lister_medecin'); ?>">Consulter médecins</a></li>
                                <li><a href="index.php?page=<?php echo base64_encode('sfhpages/sfhmedecin/ajouter_medecin'); ?>">Ajouter médecin</a></li>
                                

                            </ul>
                        </li>
                        <li class="sub-menu">
                            <a href="javascript:;">
                                <i class="fa fa-book"></i>
                                <span>Gérer patients</span>
                            </a>
                            <ul class="sub">
                                <li><a href="index.php?page=<?php echo base64_encode('sfhpages/sfhpatient/lister_patient'); ?>">Liste des patients</a></li>

                            </ul>
                        </li>

                        <li class="sub-menu">
                            <a href="javascript:;">
                                <i class="fa fa-tasks"></i>
                                <span>Gérer Transferts médecins</span>
                            </a>
                            <ul class="sub">
                                <li><a href="index.php?page=<?php echo base64_encode('sfhpages/sfhtransfert/lister_transfert'); ?>">Lister les transferts</a></li>
                                <li><a href="index.php?page=<?php echo base64_encode('sfhpages/sfhtransfert/ajouter_transfert'); ?>">Effectuer un Transfert</a></li>

                            </ul>
                        </li>

                         <li class="sub-menu">
                            <a href="javascript:;">
                                <i class="fa fa-cogs"></i>
                                <span>Gérer Charbot</span>
                            </a>
                            <ul class="sub">
                                <li><a href="index.php?page=<?php echo base64_encode('sfhpages/charbot admin/admin'); ?>">Ajouter Question et Reponse</a></li>

                            </ul>
                        </li>

                       <!-- <li class="sub-menu">
                            <a href="javascript:;">
                                <i class="fa fa-cogs"></i>
                                <span>Gérer pharmacie</span>
                            </a>
                            <ul class="sub">
                                <li><a href="index.php?page=<?php echo base64_encode('sfhpages/sfhpharmacie/ajouter_pharmacie'); ?>">Ajouter pharmacies</a></li>
                                <li><a href="index.php?page=<?php echo base64_encode('sfhpages/sfhpharmacie/lister_pharmacie'); ?>">Lister pharmacies</a></li>
                            </ul>
                        </li>-->

                        <li>
                            <a href="#">
                                <i class="fa fa-envelope"></i>
                                <span>Discussion</span>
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
            
              $(document).ready(function() {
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
