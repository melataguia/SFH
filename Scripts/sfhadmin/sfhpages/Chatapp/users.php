<?php 
  session_start();
  include_once "php/config.php";
  if(!isset($_SESSION['unique_id'])){
    header("location: login.php");
  }
?>
<?php include_once "header.php"; ?>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="">
        <meta name="author" content="HEALTH CENTRE">
        <meta name="keyword" content="HEALTH CENTRE, Bootstrap, Admin, Template, Theme, Responsive, Fluid, Retina">
        <title>HC - ADMIN</title>

        <!-- Favicons -->
        <link href="../img/calibre.jpg" rel="icon" class="img-circle">
        <!--  pour la validation des formulaires -->

        <link rel="stylesheet" href="./sfhplugins/bootstrapvalidator/css/bootstrapValidator.min.css">
        <link rel="stylesheet" href="./sfhplugins/bootstrapvalidator/css/bootstrapValidator.css">  
        <script src="./js/jquery-2.0.3.min.js"></script>
        <!--  <link href="img/apple-touch-icon.png" rel="apple-touch-icon">-->

        <!-- Bootstrap core CSS -->
        <link href="./lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
        <!--  pour la recherche -->
        <link rel="stylesheet" type="text/css" href="./sfhplugins/dataTables/dataTables.bootstrap.css" >
        <link rel="stylesheet" type="text/css" href="./sfhplugins/dataTables/responsive.bootstrap.min.css" >



        <!--external css-->
        <link href="./lib/font-awesome/css/font-awesome.css" rel="stylesheet" />
        <link rel="stylesheet" type="text/css" href="./css/zabuto_calendar.css">
        <link rel="stylesheet" type="text/css" href="./lib/gritter/css/jquery.gritter.css" />
        <!-- Custom styles for this template -->
        <link rel="stylesheet" type="text/css" href="./css/stylo.css">
        <link href="./css/style-responsive.css" rel="stylesheet">
        <script src="./lib/chart-master/Chart.js"></script>
        <script src="./js/script.js"></script>

        <link rel="stylesheet" type="text/css" href="./css/style.css">


        <!-- =======================================================
          Template Name: SFH
          Template URL: https://templatemag.com/SFH-bootstrap-admin-template/
          Author: TemplateMag.com
          License: https://templatemag.com/license/
        ======================================================= -->
    </head>

<body>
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
                                <li><a href="../index1.php?lock" class="pull-right btn btn-danger" style="margin-top: 15px; color:black;" ><i class="fa fa-power-off"></i> Deconnexion </a></li>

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
                            <span>Bienvenue sur le chat</span>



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
                    <span class="pull-right"><a href="index.php" class="logo"> <b><center>INTERFACE DE<span> CHAT ET </span> APPEL VIDEOS</center></b></a></span> 
                </div>
                <div class="top-menu">
                    <ul class="nav pull-right top-menu">
                    </ul>
                </div>
            </header>

    <body>
       

            <!--header end-->
            <!-- **********************************************************************************************************************************************************
                MAIN SIDEBAR MENU
                *********************************************************************************************************************************************************** -->
            <!--sidebar start-->

            
            <section id="main-content">
                <section >
                    <div >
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
                       <!-- <div class="row ">
                        <!--<a href="javascript:history.go(-1)" class="btn btn-info btn-sm pull-left">Pr&eacute;cedant</a>
                    </div>-->
                        
                        

                    </div> 

                </section>
            </section>
  <div class="wrapper">
    <section class="users">
      <header>
        <div class="content">
          <?php 
            $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_SESSION['unique_id']}");
            if(mysqli_num_rows($sql) > 0){
              $row = mysqli_fetch_assoc($sql);
            }
          ?>
          <img src="php/images/<?php echo $row['img']; ?>" alt="">
          <div class="details">
            <span><?php echo $row['fname']. " " . $row['lname'] ?></span>
            <p><?php echo $row['status']; ?></p>
          </div>
        </div>
        <a href="php/logout.php?logout_id=<?php echo $row['unique_id']; ?>" class="logout">Deconnexion</a>
      </header>
      <div class="search">
        <span class="text">Selectionnez un medecin pour vous consulter</span>
        <input type="text" placeholder="Enter name to search...">
        <button><i class="fas fa-search"></i></button>
      </div>
      <div class="users-list">
  
      </div>
    </section>
  </div>

  <script src="javascript/users.js"></script>

</body>
</html>
