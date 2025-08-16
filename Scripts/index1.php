<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>HEALTH CENTRE</title>
        <link href="img/calibre.jpg" rel="icon" class="img-circle">
        <meta name="description" content="Free Bootstrap Theme by BootstrapMade.com">
        <meta name="keywords" content="free bootstrap themes,  free bootstrap, free website ">

        <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Open+Sans|Raleway|Candal">
        <link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
        <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
        <link rel="stylesheet" type="text/css" href="css/stylo.css">

        <script src="css/bootstrap.min.js"></script>
        <script src="css/holfder.js"></script>


    </head>
    <?php
    include("connexion.php");
    ?>



    <body id="myPage" data-spy="scroll" data-target=".navbar" data-offset="60">
        <?php
        if (isset($_GET["lock"])) {
            session_unset();
            session_destroy();
            header('location:index1.php');
            exit();
        }
        ?>
        <?php
        if (isset($_POST["let"])) { // on teste si l'utilisateur a entré une valeur
            $login = htmlspecialchars(addslashes($_POST["login"])); // récupère la valeur de login
            $password = sha1(addslashes($_POST["password"])); // récupérer la valeur du mot de passe cryptée
            $r = $ent->query("select *from utilisateur where login='" . $login . "' and password='" . $password . "'") or die(mysqli_error($ent)); // vérifier si le login est égal au login et si le mot de passe est égal au mot de passe(comparaison entre les données sql et les données PHP
            $re = mysqli_num_rows($r); //mysqli renvoie un code binaire soit 0 soit 1, 1 si il a trouvé et zéro si il n'a pas trouvé
            if ($re == 0  ) {
                echo "<script language='javascript'> alert('Aucun compte ne correspond à cet utilisateur') </script>"; // affiche ce message à l'écran si c'est 0
            } else {
                $req = mysqli_fetch_assoc($r);
                if ((int) $req['etat'] == 0) {
                    echo"<script language='javascript'>alert('Votre compte a été desactivé veuillez vous mettre en règle')</script>";
                } else {

                    // il renvoi un tableau et $r recoit un tableau assosciatif
                    $_SESSION ["iduser"] = $req["iduser"]; // initialisation des variables de session,comparaison et chargement des données enregistrées dans la bd (données enregistrées lors de l'inscription de l'user)dans la variable session
                    $_SESSION ["login"] = $req["login"];
                    $_SESSION ["password"] = $req["password"];
                    $_SESSION ["role"] = $req["role"];

                    $_SESSION ["timeout"] = time() + 1 * 3600;

                    if (($_SESSION ["login"]) && ($_SESSION ["password"])) {
                        if ($_SESSION ["role"] == "administrateur") {
                            header('location:sfhadmin/index.php');
                        } else {
                            if ($_SESSION["role"] == "medecin") {
                                header('location:sfhadmin/index3.php');
                            } else {

                                if ($_SESSION["role"] == "patient") {
                                    header('location:sfhadmin/index2.php');
                                }
//                                         var_dump($_SESSION);
//                      die();
                            }
                        }
                    }
                }
            }
        }
        ?>

<!--       <span style="font-size: 30px; position: absolute; color: green; top: 2px; right: 600px;">B i e n v e n u e  s u r  S t r u g g l e  F o r  H e a l t h</span>


        banner-->

        <div>

            <div id="moncarousel" class="carousel slide " data-ride="carousel">

                <ol class="carousel-indicators">
                    <li data-target="#moncarousel" data-slide-to="0" class="active"></li>
                    <li data-target="#moncarousel" data-slide-to="1"></li>
                    <!--                    <li data-target="#moncarousel" data-slide-to="2"></li>
                                        <li data-target="#moncarousel" data-slide-to="3"></li>
                                        <li data-target="#moncarousel" data-slide-to="4"></li>
                                        <li data-target="#moncarousel" data-slide-to="5"></li>-->
                </ol>

                <!-- division pour image de caroussel -->
                <div class="carousel-inner ">

                    <!--                    <div class="item active">
                                            <img src="img/afrik5.jpg" style="background-repeat: repeat-x;"alt="heath1" >
                                        </div>-->
                    <div class="item  active">
                        <img src="img/img4.jpg"  alt="health3">
                    </div>

                    <!--                    <div class="item">
                    
                                            <img src="img/afrik5.jpg" alt="health2">
                                        </div>-->


                    <!--                    <div class="item">
                                            <img src="img/afrik4.jpg" alt="health4">
                                        </div>-->

                    <div class="item">
                        <img src="img/img5.jpg" alt="health6">
                    </div>
                    <!-- <div class="item">
                                            <img src="img/afrik6.jpg" alt="health6">
                                        </div>-->
                </div>

                <!-- controle gauche et droit-->
                <a class="left carousel-control " href="#moncarousel" data-slide="prev">
                    <span class="glyphicon glyphicon-chevron-left" style="background: RGBA(13, 70, 83);height: 40px; "></span>
                    <span class="sr-only">Précédent</span>
                </a>
                <a class="right carousel-control" href="#moncarousel" data-slide="next">
                    <span class="glyphicon glyphicon-chevron-right" style="background: RGBA(13, 70, 83);height: 40px; "></span>
                    <span class="sr-only">Suivant</span>
                </a>

            </div>

        </div>

        <div>

            <nav class="navbar navbar-default navbar-fixed-top">
                <div class="container col-lg-12 ">
                    <div class="col-lg-12">
                        <div class="navbar-header">
                            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                            </button>

                        </div>
                        <div class="collapse navbar-collapse navbar-left" id="myNavbar"  >
                            <ul class="nav navbar-nav" >

                                <li class="active"><a href="#banner" style="color: black !important; font-size: 15px;"><b>Accueil</b></a></li>
                                <li class=""><a href="#service" style="color: black !important; font-size: 15px;" ><b>Services</b></a></li>
                                <li class=""><a href="#planning" style="color: black !important; font-size: 15px;"><b>Planning</b></a></li>
                                <li class=""><a href="#rdv" style="color: black !important; font-size: 15px;"><b>Parler à un Médecin</b></a></li>
                                <li class=""><a href="#apropos" style="color: black !important; font-size: 15px;"><b>A propos</b></a></li>
                                <li class=""><a href="maladies.php" style="color: black !important; font-size: 15px;"><b>Maladies</b></a></li>
                                <li class=""><a href="#contact" style="color: black !important; font-size: 15px;"><b>Contact</b></a></li>
                                <li class=""><a href="bot.php" style="color: black !important; font-size: 15px;"><b>Service client</b></a></li>


                            </ul>

                        </div>
                        <div>
                            <ul class=" pull-right">
                                <li><a style="color: black !important; font-size: 15px;" href="inscription.php"><span><i id="inscription" class="fa fa-male"></i>Inscription</span></a></li>
                                <!-- Modal -->


                                <li><span style="color: black !important; font-size: 15px;" data-toggle="modal" data-target="#myModal "><i id="loginForm" class="fa fa-lock"></i>Connexion</span></li>

                            </ul>


                        </div>
                    </div>

            </nav>




            <div class="container">
                <div class="row">
                    <div class="banner-info">


                        <div class="overlay-detail text-center">
                            <a href="#service"><i class="fa fa-angle-down"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--/ banner-->
    <!--service-->
    <section id="service" class="section-padding">


        <div class="col-lg-4 etape1" >
            <img src="wp-content/uploads/2018/04/personnalid-1.png" class="attachment-full size-full" alt="" width="100" height="100">                        

            <h5 style="text-transform: Uppercase;font-weight: 600">1. Créez votre compte</h5>

            <div class="eltd-iwt-text-holder">
                <p>Inscrivez-vous gratuitement en moins de 2 minutes et accédez à votre espace privé. Dans ce dernier vos données sont sécurisées et soumises au secret médical, tout comme les entretiens que vous avez avec nos médecins.</p>

            </div>
        </div>



        <div class="col-lg-4 etape2">

            <img src="wp-content/uploads/2018/04/p-medecin-1.png" class="attachment-full size-full" alt="" width="100" height="100">                        

            <h5 style="text-transform: Uppercase;font-weight: 600">2. Consultez immédiatement</h5>
            <div class="eltd-iwt-text-holder">
                <p>Nous recherchons les médecins disponibles immédiatement. Ils vous répondent en vidéo, en moins de 5 minutes, jour et nuit. Vous êtes mobile ? Nous aussi : vous pouvez utiliser Struggleforhealth de n'importe où dans le Monde.</p>

            </div>
        </div>


        <div class="col-lg-4 etape3"  >  
            <img src="wp-content/uploads/2018/04/prescription-1.png" class="attachment-full size-full" alt="" width="100" height="100">                        
            <div class="eltd-iwt-text-holder">
                <p>Le médecin prépare et met à votre disposition les documents du plan de rétablissement (compte-rendu de consultation et ordonnance si nécessaire). Tout est confidentiel, gardé sur un espace accessible uniquement par vous.</p>
               <!-- <div class="overlay-detail text-center">
                    <a href="#planning"><i class="fa fa-angle-down" style="background: RGBA(13, 70, 83); "></i></a>
                </div> -->
            </div>
        </div>
    </section>

    <br><br><br><br><br><br><br><br><br><br><br><br>
    <div class="planning">
        <section id="planning" class="section-padding">
            <div class="container">
                <div class="eltd-section-subtitle-holder">
                    <span class="eltd-section-subtitle" style=";;;;;">
                        <h1><center>PLANNING DE NOS MEDECINS</center></h1>
                        <strong style=" color:black;"> Vous pouvez téléconsulter un de nos médecins spécialistes immédiatement sur les créneaux suivants : </strong>  </span>
                </div>

            </div><div class="vc_empty_space"  style="height: 32px" ><span class="vc_empty_space_inner"></span></div>

            <div class="wpb_text_column wpb_content_element ">
                <div class="wpb_wrapper">
                    <table style="border-color:black; background-color: #f0f0f0;">
                        <tbody>
                            <tr>
                                <td></td>
                                <td></td>
                                <td style="text-align: center; background-color: RGBA(13, 70, 83);"><strong>LUN.</strong></td>
                                <td style="text-align: center; background-color: RGBA(13, 70, 83);"><strong>MAR.</strong></td>
                                <td style="text-align: center;background-color: RGBA(13, 70, 83);"><strong>MER.</strong></td>
                                <td style="text-align: center;background-color: RGBA(13, 70, 83);"><strong>JEU.</strong></td>
                                <td style="text-align: center;background-color: RGBA(13, 70, 83);"><strong>VEN.</strong></td>
                                <td style="text-align: center;background-color: RGBA(13, 70, 83);"><strong>SAM.</strong></td>
                                <td style="text-align: center;background-color: RGBA(13, 70, 83);"><strong>DIM.</strong></td>
                            </tr>
                            <tr>
                                <td style="background-color: RGBA(13, 70, 83);"><strong>Généralistes </strong></td>
                                <td><strong style=" color:black;">24h/24</strong></td>
                                <td style="text-align: center;"><strong><span style="color: #f46868;">✔️</span></strong></td>
                                <td style="text-align: center;"><strong style="text-align: center;"><span style="color: #f46868;">✔️</span></strong></td>
                                <td style="text-align: center;"><strong style="text-align: center;"><span style="color: #f46868;">✔️</span></strong></td>
                                <td style="text-align: center;"><strong style="text-align: center;"><span style="color: #f46868;">✔️</span></strong></td>
                                <td style="text-align: center;"><strong style="text-align: center;"><span style="color: #f46868;">✔️</span></strong></td>
                                <td style="text-align: center;"><strong style="text-align: center;"><span style="color: #f46868;">✔️</span></strong></td>
                                <td style="text-align: center;"><strong style="text-align: center;"><span style="color: #f46868;">✔️</span></strong></td>
                            </tr>
                            <tr>
                                <td style="background-color: RGBA(13, 70, 83);"><strong>Psychiatrie / Psychologie</strong></p>
                                    <p>Médecine du sommeil et addictologie</td>
                                <td><strong style=" color:black;">24h/24</strong></td>
                                <td style="text-align: center;"></td>
                                <td style="text-align: center;"><strong style="text-align: center;">✔️</strong></td>
                                <td style="text-align: center;"><strong style="text-align: center;">✔️</strong></td>
                                <td style="text-align: center;"><strong style="text-align: center;">✔️</strong></td>
                                <td style="text-align: center;"><strong style="text-align: center;">✔️</strong></td>
                                <td style="text-align: center;"><strong style="text-align: center;">✔️</strong></td>
                                <td style="text-align: center;"><strong style="text-align: center;">✔️</strong></td>
                            </tr>
                            <tr>
                                <td style="background-color: RGBA(13, 70, 83);"><strong>Dentistes</strong></td>
                                <td><strong style="text-align: center; color:black;">10h/19H</strong></td>
                                <td><strong style="text-align: center;">✔️</strong></td>
                                <td><strong style="text-align: center;">✔️</strong></td>
                                <td><strong style="text-align: center;">✔️</strong></td>
                                <td><strong style="text-align: center;">✔️</strong></td>
                                <td><strong style="text-align: center;">✔️</strong></td>
                                <td><strong style="text-align: center;">✔️</strong></td>
                                <td><strong style="text-align: center;">✔️</strong></td>
                            </tr>
                            <tr>
                                <td style="background-color: RGBA(13, 70, 83);"><strong>Gynécologie / Grossesse / Périnatalité</strong></td>
                                <td><strong style="text-align: center; color:black;">9h30/16h</strong></td>
                                <td><strong> </strong></td>
                                <td><strong> </strong></td>
                                <td><strong style="text-align: center;">✔️</strong></td>
                                <td><strong> </strong></td>
                                <td><strong style="text-align: center;">✔️</strong></td>
                                <td><strong> </strong></td>
                                <td><strong> </strong></td>
                            </tr>
                            <tr>
                                <td><strong> </strong></td>
                                <td><strong style="text-align: center; color:black;">16h à 21h</strong></td>
                                <td><strong> </strong></td>
                                <td><strong style="text-align: center;">✔️</strong></td>
                                <td><strong> </strong></td>
                                <td><strong> </strong></td>
                                <td><strong> </strong></td>
                                <td><strong> </strong></td>
                                <td><strong> </strong></td>
                            </tr>
                            <tr>
                                <td><strong> </strong></td>
                                <td><strong style="text-align: center; color:black;">  9h30 / 21h</strong></td>
                                <td><strong> </strong></td>
                                <td><strong> </strong></td>
                                <td><strong> </strong></td>
                                <td><strong style="text-align: center;">✔️</strong></td>
                                <td><strong> </strong></td>
                                <td><strong style="text-align: center;">✔️</strong></td>
                                <td><strong style="text-align: center;">✔️</strong></td>
                            </tr>
                            <tr>
                                <td style="background-color: RGBA(13, 70, 83);"><strong>Autres spécialités</strong></td>
                                <td><strong style="color:black;">Horaires variables selon</strong></p>
                                    <p><strong style="color:black;">disponibilités des médecins</strong></td>
                                <td><strong style="text-align: center;">✔️</strong></td>
                                <td style="text-align: left;"><strong style="text-align: center;">✔️</strong></td>
                                <td style="text-align: left;"><strong style="text-align: center;">✔️</strong></td>
                                <td style="text-align: left;"><strong style="text-align: center;">✔️</strong></td>
                                <td style="text-align: left;"><strong style="text-align: center;">✔️</strong></td>
                                <td style="text-align: left;"><strong style="text-align: center;">✔️</strong></td>
                                <td style="text-align: left;"><strong>✔️</strong></td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>
        </section>
    </div>

    <!--/ service-->
    <!--cta-->
    <!--<section id="cta-1" class="section-padding"> -->

    <!-- </section>-->
    <!--cta-->
    <!--A propos-->
    <section id="apropos" class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-sm-4 col-xs-12">
                    <div class="section-title">
                        <h2 class="head-title lg-line">Qui<br>sommes-nous?</h2>
                        <hr class="botm-line" style="background:RGBA(13, 70 , 83);">
                        <p class="sec-para" style="text-align: justify; color:black;">En abregé SFH, HEALTH CENTRE est une Application Web de consultation médicale en ligne conçue et développée par Bigbang SARL, qui est une Entreprise Camerounaise de développement de logiciels et de formation des jeunes entrepreneurs dans le domaine des Technologies de l'Information et de la Communication. </p>
                        <a href="www.universbinaire.com" style="color:RGBA(13, 70 , 83);padding-top:10px;">En savoir plus</a>
                    </div>
                </div>
                <div class="col-md-9 col-sm-8 col-xs-12">
                    <div style="visibility: visible;" class="col-sm-9 more-features-box">
                        <div class="more-features-box-text">
                            <div class="more-features-box-text-icon" style="background:RGBA(13, 70 , 83);"><i class="fa fa-angle-right" aria-hidden="true"></i> </div>
                            <div class="more-features-box-text-description">
                                <h3>Des Professionnels à votre disposition</h3>
                                <p style="font-style: justify;  color:black;"> SFH offre à tous ses patients un panel de médecins professionnels appartenant à l'ordre des médecins des pays dans lequels ils exercent</p>
                            </div>
                        </div>
                        <div class="more-features-box-text">
                            <div class="more-features-box-text-icon" style="background:RGBA(13, 70 , 83);"><i class="fa fa-angle-right" aria-hidden="true"></i> </div>
                            <div class="more-features-box-text-description">
                                <h3>Nos critères de recrutement</h3>
                                <p style="text-align: justify;  color:black;">En plus de leurs formations en médecine, les médecins exerçant sur SFH sont recrutés sous étude des dossiers, ceci en fonction de leurs palmarès en tant que médecins, des cas de maladies particulièrement graves auxquels ils ont été confrontés, de leurs marges d'opérations réussites, de leurs disciplinités ainsi que d'autres multiples paramètres que SFH tient en rigueur lors du recrutement.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="rdv" class="section-padding">
        <div class="avecrdv">

            <ul type="square">
                <li>Rendez-vous en ligne </li>
                <li>Sans déplacement </li>
                <li>Selon vos disponibilités</li>
                <li>Remboursé </li>
            </ul>  <br><br>
            <button >AVEC RDV</button></a>
        </div>

        <div class="sansrdv">
            <ul type="circle">
                <li>Nos médecins sont disponibles 24h/7 </li>
                <li>Réponse après 2min</li>
                <li>Partout dans le monde</li>
                <li style="color:blue;">Non remboursé </li>
            </ul> <br><br>
            <button data-toggle="modal" data-target="#myModal" class="sincerdv">SANS RDV</button>

            <!-- Modal -->
            <div class="modal fade" id="myModal" role="dialog">
                <div class="modal-dialog">

                    <!-- Modal content-->
                    <div class="modal-content">
                        <div class="modal-header" style="background-color: RGBA(13, 70, 83); color: red !important;">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h3 class="modal-title"><center style="color:#fff;">CONNEXION HEALTH CENTRE</center></h3>

                        </div>
                        <div  class="modal-body" style="background:RGBA(13, 70 , 83,0.5);">
                            <form id="" name="login" action="" method="POST"><br>
<!--                                     <select name="role" value=""class="form-control" required="" placeholder="Entrez votre fonction">
                    <option value="patient">Patient</option>
                    <option value="medecin">Medecin</option>
                    <option value="administrateur">administrateur</option>  
                </select><br><br>-->

                                <h3 style="text-align: left;">Login</h3>
                                <div class="input-group input-group">
                                    <span class="input-group-addon">
                                        <i class="fa fa-user-circle"></i>
                                    </span>
                                    <input type="text" id="loginn" name="login" class="form-control" placeholder="username">
                                </div><br>
                                <h3 style="text-align: left;">Mot de Passe</h3>
                                <div class="input-group input-group">
                                    <span class="input-group-addon">
                                        <i class="fa fa-lock"></i>
                                    </span>
                                    <input type="password" id="passwordd" name="password" class="form-control" placeholder="password">
                                </div>
                                <div>
                                    <br>
                                    <h5><a href="mail.php" style="color: black">Mot de passe oublié?</a></h5>
                                </div>
                                <br>
                                <p>
                                <center>
                                    <input type="submit" id="submit" name="let" value="Envoyer" class="btn btn-success">
                                    <button  class="btn btn-danger" data-dismiss="modal">Fermer</button>
                                </center>
                                </p>

                            </form>
                        </div>


                    </div>

                </div>
            </div>
        </div>



    </section>
    <!--/ A propos-->
    <!--doctor team-->
    <section id="doctor-team" class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="ser-title">Nos médecins!</h2>
                    <hr class="botm-line" style="background:RGBA(13, 70 , 83);">
                </div>
                <div class="col-md-3 col-sm-3 col-xs-6">
                    <div class="thumbnail">
                        <img src="img/doc2.png" alt="..." class="team-img">
                        <div class="caption">
                            <h3>Jessica Wally</h3>
                            <p>Docteur</p>
                            <ul class="list-inline">
                                <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-3 col-xs-6">
                    <div class="thumbnail">
                        <img src="img/doc1.png" alt="..." class="team-img">
                        <div class="caption">
                            <h3>Iai Donas</h3>
                            <p>Docteur</p>
                            <ul class="list-inline">
                                <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-3 col-xs-6">
                    <div class="thumbnail">
                        <img src="img/doctor3.jpg" alt="..." class="team-img">
                        <div class="caption">
                            <h3>Amanda Denyl</h3>
                            <p>Docteur</p>
                            <ul class="list-inline">
                                <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-3 col-xs-6">
                    <div class="thumbnail">
                        <img src="img/doctor4.jpg" alt="..." class="team-img">
                        <div class="caption">
                            <h3>Jason Davis</h3>
                            <p>Docteur</p>
                            <ul class="list-inline">
                                <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--/ doctor team-->
    <!--Appréciations-->
    <section id="appreciation" class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="ser-title">Ce que d'autres patients pensent des consultations sur SFH</h2>
                    <hr class="botm-line" style="background:RGBA(13, 70 , 83);">
                </div>
                <div class="col-md-4 col-sm-4">
                    <div class="testi-details ">
                        <!-- Paragraph -->
                        <p>La consultation a Health centre est une reussite.</p>
                    </div>
                    <div class="testi-info">
                        <!-- User Image -->
                        <a href="#"><img src="img/thumb.png" alt="" class="img-responsive"></a>
                        <!-- User Name -->
                        <h3>Tsonkeng<span>Dschang-Cameroun</span></h3>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4">
                    <div class="testi-details">
                        <!-- Paragraph -->
                        <p>Eviter tout medicament acheté sans ordonnance.</p>
                    </div>
                    <div class="testi-info">
                        <!-- User Image -->
                        <a href="#"><img src="img/thumb.png" alt="" class="img-responsive"></a>
                        <!-- User Name -->
                        <h3>Onana<span>Abidjan-Cote d'Ivoire</span></h3>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4">
                    <div class="testi-details">
                        <!-- Paragraph -->
                        <p>La santé pour tous c'est sur Health centre.</p>
                    </div>
                    <div class="testi-info">
                        <!-- User Image -->
                        <a href="#"><img src="img/thumb.png" alt="" class="img-responsive"></a>
                        <!-- User Name -->
                        <h3>Youdess<span>Bamenda-Cameroun</span></h3>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--/ Appréciations-->

    <!--contact-->
    <section id="contact" class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="ser-title">CONTACTEZ-NOUS</h2>
                    <hr class="botm-line" style="background:RGBA(13, 70 , 83);">
                </div>
                <div class="col-md-4 col-sm-4">
                    <h3>Infos Contact</h3>
                    <div class="space"></div>
                    <p><i class="fa fa-map-marker fa-fw pull-left fa-2x"></i>Carrefour Cepeer<br> Yaoundé</p>
                    <div class="space"></div>
                    <p><i class="fa fa-envelope-o fa-fw pull-left fa-2x"></i>info@Bigbangsarl.com</p>
                    <div class="space"></div>
                    <p><i class="fa fa-phone fa-fw pull-left fa-2x"></i>(00237) 695 346 251</p>
                </div>
                <div class="col-md-8 col-sm-8 marb20">
                    <div class="contact-info">
                        <h3 class="cnt-ttl">Faites vos remarques Ici !</h3>
                        <div class="space"></div>
                        <div id="sendmessage">Votre message a été envoyé. Merci!</div>
                        <div id="errormessage"></div>
                        <form action="" method="post" role="form" class="contactForm">
                            <div class="boxcontact">
                                <div class="form-group">
                                    <input type="text" name="name" class="form-control" id="name" placeholder="Votre Nom" data-rule="minlen:4" data-msg="S'il vous plai entrez zu moins 04 caractères" />
                                    <div class="validation"></div>
                                </div>
                                <div class="form-group">
                                    <input type="email" class="form-control" name="email" id="email" placeholder="Votre Email" data-rule="email" data-msg="S'il vous plait veuillez entrer une email valide" />
                                    <div class="validation"></div>
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control" name="subject" id="subject" placeholder="Objet" data-rule="minlen:4" data-msg="Please enter at least 8 chars of subject" />
                                    <div class="validation"></div>
                                </div>
                                <div class="form-group">
                                    <textarea class="form-control" name="message" rows="5" data-rule="required" data-msg="Veuillez écrire une note s'il vous plait :" placeholder="Message"></textarea>
                                    <div class="validation"></div>
                                </div>


                                <div class="form-action">
                                    <button type="submit" class="btn btn-form" style="background:RGBA(13, 70 , 83);">Envoyer</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--/ contact-->
    <!--footer-->
    <footer id="footer">
        <div class="top-footer">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 col-sm-4 marb20">
                        <div class="ftr-tle">
                            <h4 class="white no-padding">A propos Us</h4>
                        </div>
                        <div class="info-sec">
                            <p>PLanning pour tous.</p>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-4 marb20">
                        <div class="ftr-tle">
                            <h4 class="white no-padding">Quick Links</h4>
                        </div>
                        <div class="info-sec">
                            <ul class="quick-info">
                                <li><a href="index.php"><i class="fa fa-circle"></i>Accueil</a></li>
                                <li><a href="#service"><i class="fa fa-circle"></i>Service</a></li>
                                <li><a href="#contact"><i class="fa fa-circle"></i>Appointment</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-4 marb20">
                        <div class="ftr-tle">
                            <h4 class="white no-padding">Follow us</h4>
                        </div>
                        <div class="info-sec">
                            <ul class="social-icon">
                                <li class="bglight-blue"><i class="fa fa-facebook"></i></li>
                                <li class="bgred"><i class="fa fa-google-plus"></i></li>
                                <li class="bgdark-blue"><i class="fa fa-linkedin"></i></li>
                                <li class="bglight-blue"><i class="fa fa-twitter"></i></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-line">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        © Copyright 2021 HEALTH CENTRE . All Rights Reserved
                        <div class="credits">

                            Designed by <a href="https://Bigbang.com/">Bigbang.com</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!--/ footer-->

    <script src="js/jquery.min.js"></script>
    <script src="js/jquery.easing.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/custom.js"></script>
    <script src="contactform/contactform.js"></script>

</body>

</html>
