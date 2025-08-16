<?php 
require "inc/db.php";
?>

<!DOCTYPE html>
<html lang="fr">
   <!-- Basic -->
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <!-- Mobile Metas -->
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <meta name="viewport" content="initial-scale=1, maximum-scale=1">
   <!-- Site Metas -->
   <title>Health Centre</title>
   <meta name="keywords" content="">
   <meta name="description" content="">
   <meta name="author" content="">
   <!-- Site Icons -->
   <link rel="shortcut icon" href="../img/calibre.jpg" type="image/x-icon" />
   <link rel="apple-touch-icon" href="images/apple touch icon.png">
   <!-- Bootstrap CSS -->
   <link rel="stylesheet" href="css/bootstrap.min.css">
   <!-- Site CSS -->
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
               
               <div class="right-header">
                  <div class="header-info">
                     <div class="info-inner">
                       
                     </div>
                     <div class="info-inner">
                       	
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
              
              
            </div>
         </div>
      </header>
      <!-- end section -->
      <!-- end section -->
	  
	  <!-- doctor -->
	  
	  <div id="doctors" class="parallax section db" data-stellar-background-ratio="0.4" style="background:#fff;position:relative;top:110px" data-scroll-id="doctors" tabindex="-1">
        <div class="container">
		
		<div class="heading">
         <span class="icon-logo"><img src="images/logo icon.png" alt="#"></span>
         <?php if(!empty($_POST['medicament'])): $variable = $_POST['medicament'];$tableau = [];?> <?php if($req = mysqli_query($bdd, "SELECT $variable FROM correspondancemedicament")): 
         if((mysqli_num_rows($req)) == 0){echo '<h2>Aucun resultat disponible pour votre recherche</h2>';}else{echo '<h2>Vous pouvez retrouver ce medicament dans les pharmacies suivantes</h2>';}?><?php endif ?>
      </div>

            <?php while($donnees = mysqli_fetch_assoc($req)): $tableau[] = $donnees["paracetamol"];?><?php endwhile;?>
            <?php foreach($tableau as $valeur): $requete = mysqli_query($bdd, "SELECT * FROM pharmacie WHERE nompharmacie = '$valeur'");?>
               <div class="row dev-list text-center">
                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 wow fadeIn" data-wow-duration="1s" data-wow-delay="0.2s" style="visibility: visible; animation-duration: 1s; animation-delay: 0.2s; animation-name: fadeIn;">
            <?php while($element = mysqli_fetch_assoc($requete)):?>
                   
                <div class="widget clearfix">
                        <div style="height: 200px; width: 300px"><?php $a = $element['carte']; echo "$a"; ?></div>
                        <div class="widget-title">
                        <?php $b = $element['nompharmacie']; echo "$b"; ?>
                        <br>
                        <?php $c = $element['nomquartierp']; echo "$c"; ?>
                        </div>
                        <!-- end title -->
                        <div class="footer-social">
                           <a href="login.php" class="btn grd1"><i class="fa fa-eye"></i></a>
                        </div>
                    </div><!--widget -->
                </div><!-- end col -->
                <?php endwhile;?>
                <?php endforeach; ?>
                <?php endif; ?>
                <?php if(empty($_POST['medicament'])): ?>
                    <h2>Aucun resultat disponible pour votre recherche</h2>
                <?php endif; ?>

                <!--<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 wow fadeIn" data-wow-duration="1s" data-wow-delay="0.4s" style="visibility: visible; animation-duration: 1s; animation-delay: 0.4s; animation-name: fadeIn;">
                    <div class="widget clearfix">
                        <img src="images/doc2.jpg" alt="" class="img-responsive img-rounded">
                        <div class="widget-title">
                            <h3>Mendomo elise</h3>
                            <small>Chirurgien</small>
                        </div>-->
                        <!-- end title -->


                        <!--<div class="footer-social">
                            <a href="login.php" class="btn grd1"><i class="fa fa-comment-o"></i></a>
                        </div>-->
                    <!--</div>--><!--widget -->
                <!--</div>--><!-- end col -->

               <!--<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 wow fadeIn">
                    <div class="widget clearfix">
                        <img src="images/doctor_03.jpg" alt="" class="img-responsive img-rounded">
                        <div class="widget-title">
                            <h3>Matthew Bayliss</h3>
                            <small>Chirugien</small>
                        </div>-->
                        <!-- end title -->

                        <!--<div class="footer-social">
                        <a href="login.php" class="btn grd1"><i class="fa fa-comment-o"></i></a>
                        </div>-->
                    <!--</div>--><!--widget -->
                <!--</div>--><!-- end col -->

            </div><!-- end row -->
        </div><!-- end container -->
    </div>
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
                     <p>© 2021 Health-Centre. All Rights Reserved.</p>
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
   </body>
</html>
