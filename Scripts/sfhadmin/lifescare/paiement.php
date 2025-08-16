<?php 
session_start();
require 'inc/function.php';
logged_only(); ?>

<!DOCTYPE html>
<html lang="fr">
   <!-- Basic -->
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <!-- Mobile Metas -->
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <meta name="viewport" content="initial-scale=1, maximum-scale=1">
   <!-- Site Metas -->
   <title>First Care - Faites Vous consulter en ligne</title>
   <meta name="keywords" content="">
   <meta name="description" content="">
   <meta name="author" content="">
   <!-- Site Icons -->
   <link rel="shortcut icon" href="images/fevicon2.png" type="image/x-icon" />
   <link rel="apple-touch-icon" href="images/apple touch icon.png">
   <!-- Bootstrap CSS -->
   <link rel="stylesheet" href="css/bootstrap.min.css">
   <!-- Site CSS -->
   <link rel="stylesheet" href="stylebot.css">
   <link rel="stylesheet" href="style.css">
   <!-- Colors CSS -->
   <link rel="stylesheet" href="css/colors.css">
   <!-- ALL VERSION CSS -->
   <link rel="stylesheet" href="css/versions.css">
   <!-- Responsive CSS -->
   <link rel="stylesheet" href="css/responsive.css">
   <!-- Custom CSS -->
   <link rel="stylesheet" href="css/custom.css">
   <!-- Modernizer for Portfolio -->
   <script src="js/modernizer.js"></script>
   <!-- [if lt IE 9] -->
   </head>
   <body class="clinic_version">
      <!-- LOADER -->
      <div id="preloader">
         <img class="preloader" src="images/loaders/heart-loading2.gif" alt="">
      </div>
      <!-- END LOADER -->
      <header>
         <div class="header-top wow fadeIn">
            <div class="container">
               <span class=""><img src="images/bot_avatar.png" alt="" srcset="" style="cursor:pointer" class="bot"></span> 
               <a class="navbar-brand" href="Acceuil.php"><img src="images/fc 2.png" alt="image"></a>
               <div class="right-header">
                  <div class="header-info">
                     <div class="info-inner">
                        <span class="icontop"><img src="images/phone-icon.png" alt="#"></span>
                        <span class="iconcont"><a href="tel:+237 690197100">+237 690197100</a></span>	
                     </div>
                     <div class="info-inner">
                        <span class="icontop"><i class="fa fa-envelope" aria-hidden="true"></i></span>
                        <span class="iconcont"><a data-scroll href="mailto:info@FirstCare.com">info@Firstcare.com</a></span>	
                     </div>
                     <div class="info-inner">
                        <!--<span class="icontop"><i class="fa fa-clock-o" aria-hidden="true"></i></span>
                        <span class="iconcont"><a data-scroll href="#">Daily: 24h/24 ;7j/7</a></span>-->
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="header-bottom wow fadeIn">
            <div class="container">
               <nav class="main-menu">
                  <div class="navbar-header">
                     <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar"><i class="fa fa-bars" aria-hidden="true"></i></button>
                  </div>
				  
                  <div id="navbar" class="navbar-collapse collapse">
                     <ul class="nav navbar-nav">
                        <li><a class="active" href="Accueil.php">Acceuil</a></li>
                        <li><a data-scroll href="Accueil.php">A propos</a></li>
                        <!--li><a data-scroll href="#MEDECINS">Médecins</a></li>-->
                        <li><a data-scroll href="Accueil.php">Contact</a></li>
                        <li><a class="" href="logout.php">Deconnexion</a></li>
                     </ul>
                  </div>
               </nav>
               <div class="serch-bar">
                  <div id="custom-search-input">
                     <div class="input-group col-md-12">
                        <input type="text" class="form-control input-lg" placeholder="Rechercher medicament" />
                        <span class="input-group-btn">
                        <button class="btn btn-info btn-lg" type="button">
                        <i class="fa fa-search" aria-hidden="true"></i>
                        </button>
                        </span>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </header>
      <!-- end section -->

      <div id="service" class="services wow fadeIn" style="position: relative;top:150px">
         <div class="container">
            <div class="row">
               <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">
                  </div>
               </div>
               <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                  <div class="appointment-form" style="position:relative;">
                     <h3 style="text-align: center;"><span>+ </span> PREMIERE FORMULE</h3>
                     <div class="form" style="position:relative;top:50px">
                        <form action="">
                           <fieldset>
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                 <div class="row">
                                 <div class="form-control" style="padding: 60px;display:flex;justify-content:center;align-items:center;border:none">
                                       <div class="center" style="font-size: 1.5em;font-family:Arial, Helvetica, sans-serif"><i>10 000 FCFA/Mois</i> </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="position: absolute;bottom:0;position:relative;top:50px">
                                 <div class="row">
                                    <div class="form-group">
                                      <div class="center"><a href="medecin.php"><button type="button">Souscrire</button></div></a> 
                                    </div>
                                 </div>
                              </div>
                           </fieldset>
                        </form>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                  <div class="appointment-form" style="position:relative;">
                  <h3 style="text-align: center;"><span>+ </span> DEUXIEME FORMULE</h3>
                     <div class="form" style="position:relative;top:50px">
                     <form action="">
                           <fieldset>
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                 <div class="row">
                                 <div class="form-control" style="padding: 60px;display:flex;justify-content:center;align-items:center;border:none">
                                       <div class="center" style="font-size: 1.5em;font-family:Arial, Helvetica, sans-serif"><i>20 000 FCFA/Mois</i> </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="position: absolute;bottom:0;position:relative;top:50px">
                                 <div class="row">
                                    <div class="form-group">
                                    <div class="center"><a href="php/login.php"><button type="button">Souscrire</button></div></a>
                                    </div>
                                 </div>
                              </div>
                           </fieldset>
                        </form>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                  <div class="appointment-form" style="position:relative;">
                  <h3 style="text-align: center;"><span>+ </span> TROSIEME FORMULE</h3>
                     <div class="form" style="position:relative;top:50px">
                     <form action="">
                           <fieldset>
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                 <div class="row">
                                 <div class="form-control" style="padding: 60px;display:flex;justify-content:center;align-items:center;border:none">
                                       <div class="center" style="font-size: 1.5em;font-family:Arial, Helvetica, sans-serif"><i>30 000 FCFA/Mois</i> </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="position: absolute;bottom:0;position:relative;top:50px">
                                 <div class="row">
                                    <div class="form-group">
                                    <div class="center"><a href="php/login.php"><button type="button">Souscrire</button></div></a>
                                    </div>
                                 </div>
                              </div>
                           </fieldset>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- end section -->
	  
	  <!-- doctor -->
	  <!-- end doctor section -->
      <!-- end section -->
      <div id="getintouch" class="section wb wow fadeIn" style="padding-bottom:0;">
         <div class="container">
            <div class="heading">
               <span class="icon-logo"><img src="images/logo icon.png" alt="#"></span>
               <h2>Laissez nous un message</h2>
            </div>
         </div>
         <div class="contact-section">
            <div class="form-contant">
               <form id="ajax-contact" action="assets/mailer.php" method="post">
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group in_name">
                           <input type="text" class="form-control" placeholder="Nom" required="required">
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group in_email">
                           <input type="email" class="form-control" placeholder="E-mail" required="required">
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group in_email">
                           <input type="tel" class="form-control" id="phone" placeholder="Numero de telephone" required="required">
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group in_email">
                           <input type="text" class="form-control" id="subject" placeholder="Sujet" required="required">
                        </div>
                     </div>
                     <div class="col-md-12">
                        <div class="form-group in_message"> 
                           <textarea class="form-control" id="message" rows="5" placeholder="Message" required="required"></textarea>
                        </div>
                        <div class="actions">
                           <input type="submit" value="Envoyer" name="submit" id="submitButton" class="btn small" title="Submit Your Message!">
                        </div>
                     </div>
                  </div>
               </form>
            </div>
            <div id="googleMap" style="width:100%;height:450px;"></div>
         </div>
      </div>
      <footer id="footer" class="footer-area wow fadeIn">
         <div class="container">
            <div class="row">
               <div class="col-md-4">
                  <div class="logo padding">
                     <a href=""><img src="images/fc 2.png" alt=""></a>
                     <p>Faites-vous consulter partout, sur tout, et pour tout</p>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="footer-info padding">
                     <h3>Contactez nous </h3>
                     <p><i class="fa fa-map-marker" aria-hidden="true"></i> PO Box 16122 yaounde-Cameroun</p>
                     <p><i class="fa fa-paper-plane" aria-hidden="true"></i> info@Firstcare.com</p>
                     <p><i class="fa fa-phone" aria-hidden="true"></i>+237 690197100</p>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="subcriber-info">
                     <h3>Newsletter</h3>
                     <p>Inscrivez-vous a la newsletter</p>
                     <div class="subcriber-box">
                        <form id="mc-form" class="mc-form">
                           <div class="newsletter-form">
                              <input type="email" autocomplete="off" id="mc-email" placeholder="Entrez votre email" class="form-control" name="EMAIL">
                              <button class="mc-submit" type="submit"><i class="fa fa-paper-plane"></i></button> 
                              <div class="clearfix"></div>
                              <!-- mailchimp-alerts Start -->
                              <div class="mailchimp-alerts">
                                 <div class="mailchimp-submitting"></div>
                                 <!-- mailchimp-submitting end -->
                                 <div class="mailchimp-success"></div>
                                 <!-- mailchimp-success end -->
                                 <div class="mailchimp-error"></div>
                                 <!-- mailchimp-error end -->
                              </div>
                              <!-- mailchimp-alerts end -->
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </footer>
      <div class="copyright-area wow fadeIn">
         <div class="container">
            <div class="row">
               <div class="col-md-8">
                  <div class="footer-text">
                     <p>© 2021 First-care. All Rights Reserved.</p>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="social">
                     <ul class="social-links">
                        <li><a href=""><i class="fa fa-rss"></i></a></li>
                        <li><a href=""><i class="fa fa-facebook"></i></a></li>
                        <li><a href=""><i class="fa fa-twitter"></i></a></li>
                        <li><a href=""><i class="fa fa-google-plus"></i></a></li>
                        <li><a href=""><i class="fa fa-youtube"></i></a></li>
                        <li><a href=""><i class="fa fa-pinterest"></i></a></li>
                     </ul>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- end copyrights -->
      <a href="#home" data-scroll class="dmtop global-radius"><i class="fa fa-angle-up"></i></a>
      <!-- all js files -->
      <script src="js/all.js"></script>
      <!-- all plugins -->
      <script src="js/custom.js"></script>
      <!-- map -->
     <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCNUPWkb4Cjd7Wxo-T4uoUldFjoiUA1fJc&callback=myMap"></script>
     <script>
        function talk(){
            var know ={
                "Hi":"Hello",
                "How Are You?":"Great !",
                "Bye":"Have A Nice Day !",
                "Hello":"Hi , Whats Up"
            };
            var user = document.getElementById('userBox').value;
            document.getElementById('chatLog').innerHTML = user + "<br>";
            if(user in know){
                document.getElementById('chatLog').innerHTML = know[user] + "<br>";
            }else{
                document.getElementById('chatLog').innerHTML = "I do not understand .";
            }
        }
    </script>
   </body>
</html>
