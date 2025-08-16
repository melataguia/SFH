<?php
session_start();
require "../inc/db.php";
require '../inc/function.php';
if(!empty($_POST))
{
  $errors = [];
  $donnees = [];
  require_once '../inc/db.php';

  if(!empty($_POST['pseudo']) AND !empty($_POST['password']))
  {
    $req = mysqli_prepare($bdd, "SELECT * FROM utilisateur WHERE pseudonyme = ?");
    mysqli_stmt_bind_param($req, "s", $_POST['pseudo']);
    mysqli_stmt_execute($req);
    mysqli_stmt_bind_result($req, $_SESSION['id'], $_SESSION['pseudonyme'], $_SESSION['email'], $_SESSION['password'],$_SESSION['statut']);
    mysqli_stmt_fetch($req);
    if(password_verify($_POST['password'], $_SESSION['password']))
    {
		if($_SESSION['statut'] == "medecin")
		{
			header('Location: ../login.php');
		}
		else
		{
			header('Location: ../Accueil.php');
		}
      exit();
    }
    else
    {
      echo '<script>alert("pseudonyme ou mot de passe incorect")</script>';
    }
  }
} 
?>

<!doctype html>
<html class="no-js" lang="">


<!-- Mirrored from affixtheme.com/html/xmee/demo/login-23.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 10 Aug 2021 10:07:50 GMT -->
<head>
	<meta charset="utf-8">
	<meta http-equiv="x-ua-compatible" content="ie=edge">
	<title>First Care | Connectez vous à votre compte</title>
	<meta name="description" content="">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Favicon -->
	<link rel="shortcut icon" type="image/x-icon" href="img/fevicon2.png">
	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<!-- Fontawesome CSS -->
	<link rel="stylesheet" href="css/fontawesome-all.min.css">
	<!-- Flaticon CSS -->
	<link rel="stylesheet" href="font/flaticon.css">
	<!-- Google Web Fonts -->
	<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&amp;display=swap" rel="stylesheet">
	<!-- Custom CSS -->
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<!--[if lt IE 8]>
        <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
    <![endif]-->
	<section class="fxt-template-animation fxt-template-layout23" data-bg-image="img/figure/bg23-l.jpg">
		<div class="fxt-bg-overlay" data-bg-image="img/elements/overlay.png">
			<div class="fxt-content">
				<div class="fxt-header">
					<a href="login-23.php" class="fxt-logo"><img src="img/logo icon.png" alt="Logo"></a>
				</div>
				<div class="fxt-form">
					<p>Connectez vous à votre Compte</p>
					<form method="POST">
						<div class="form-group">
							<div class="fxt-transformY-50 fxt-transition-delay-1">
								<input type="text" id="" class="form-control" name="pseudo" placeholder="Entrez Votre pseudo" required="required">
							</div>
						</div>
						<div class="form-group">
							<div class="fxt-transformY-50 fxt-transition-delay-2">
								<input id="password" type="password" class="form-control" name="password" placeholder="Entrez votre mot de passe" required="required">
								<i toggle="#password" class="fa fa-fw fa-eye toggle-password field-icon"></i>
							</div>
						</div>
						<div class="form-group">
							<div class="fxt-transformY-50 fxt-transition-delay-3">
								<div class="fxt-checkbox-area">
									<div class="checkbox">
										<input id="checkbox1" type="checkbox">
										<label for="checkbox1">se souvenir de moi</label>
									</div>
									<a href="forgot-password-23.html" class="switcher-text">Mot de passe oublie</a>
								</div>
							</div>
						</div>
						<div class="form-group">
							<div class="fxt-transformY-50 fxt-transition-delay-4">
								<button type="submit" class="fxt-btn-fill">Connexion</button>
							</div>
						</div>
					</form>
					<div class="fxt-style-line">
						<div class="fxt-transformY-50 fxt-transition-delay-5">
							<h3>Vous n'avez pas encore de compte ?</h3>
						</div>
				    </div>
					<div class="form-control">
						<div class="fxt-transformY-50 fxt-transition-delay-4">
							<a href="inscription.php" style="background: none;"><button type="button" class="fxt-btn-fill" style="background: none;border:1px solid deepskyblue">Inscrivez-vous</button></a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- jquery-->
	<script src="js/jquery-3.5.0.min.js"></script>
	<!-- Popper js -->
	<script src="js/popper.min.js"></script>
	<!-- Bootstrap js -->
	<script src="js/bootstrap.min.js"></script>
	<!-- Imagesloaded js -->
	<script src="js/imagesloaded.pkgd.min.js"></script>
	<!-- Validator js -->
	<script src="js/validator.min.js"></script>
	<!-- Custom Js -->
	<script src="js/main.js"></script>
	<script src="../javascript/pass-show-hide.js"></script>
    <script src="../javascript/signup.js"></script>

</body>


<!-- Mirrored from affixtheme.com/html/xmee/demo/login-23.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 10 Aug 2021 10:07:50 GMT -->
</html>