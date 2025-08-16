<?php
session_start();
require "../inc/db.php";
require '../inc/function.php';
if(!empty($_POST))
{
  $errors = [];
  $donnees = [];
  require_once '../inc/db.php';
  if(empty($_POST['pseudonyme_i']) OR !preg_match('/^[a-zA-Z0-9_]+$/', $_POST['pseudonyme_i']))
  {
    $errors['pseudonyme_i'] = "Votre pseudonyme n'est  pas valide";
  }
  else
  {
    $req = mysqli_prepare($bdd, "SELECT id FROM utilisateur where pseudonyme = ?");
    mysqli_stmt_bind_param($req, "s", $_POST['pseudonyme_i']);
    mysqli_stmt_execute($req);
    mysqli_stmt_store_result($req);
    $nb = mysqli_stmt_num_rows($req);
    if($nb >= 1)
    {
      $errors['pseudonyme_i'] = "Ce pseudo est deja pris";
    }
  }
  if(empty($_POST['email_i']) OR !filter_var($_POST['email_i'], FILTER_VALIDATE_EMAIL))
  {
    $errors['email_i'] = "Votre email n'est pas valide";
  }
  else
  {
    $req = mysqli_prepare($bdd, "SELECT id FROM utilisateur where email = ?");
    mysqli_stmt_bind_param($req, "s", $_POST['email_i']);
    mysqli_stmt_execute($req);
    mysqli_stmt_store_result($req);
    $nb = mysqli_stmt_num_rows($req);
    if($nb >= 1)
    {
      $errors['email_i'] = "Cet email est deja pris";
    }
  }
  if(strlen($_POST['password_i']) < 7)
  {
    $errors['taille_i'] = "Vous devez rentrez un mot de passe d'au moins 7 caracteres.";
  }
  if(empty($_POST['password_i']) OR $_POST['password_i'] != $_POST['passwordconfirm_i'])
  {
    $errors['password_i'] = "Vous devez rentrez un mot de passe valide.";
  }
  if(empty($errors))
  {
    $req = mysqli_prepare($bdd, "INSERT INTO utilisateur SET pseudonyme = ?, email = ?, password = ?");
    $password = password_hash($_POST['password_i'], PASSWORD_BCRYPT);
    mysqli_stmt_bind_param($req, "sss", $_POST['pseudonyme_i'], $_POST['email_i'], $password);
    mysqli_stmt_execute($req);
  }  
} 
?>



<!doctype html>
<html class="no-js" lang="">


<!-- Mirrored from affixtheme.com/html/xmee/demo/login-23.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 10 Aug 2021 10:07:50 GMT -->
<head>
	<meta charset="utf-8">
	<meta http-equiv="x-ua-compatible" content="ie=edge">
	<title>First Care | Inscription</title>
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
				<?php if(!empty($errors) AND !empty($_POST)):?>
				<div class="alert alert-danger">
				<p style="color: #777;">Vous n'avez pas rempli le formulaire correctement!</p>
				<ol>
				<?php foreach($errors as $valeur): ?>
				<li><?= $valeur ?></li>
				<?php endforeach ?>
				</ol>
				</div>
          <?php endif ?>
          <?php if(empty($errors) AND !empty($_POST)): ?>
            <div class="alert alert-success">
              <p style="color: #777;">Votre compte a ete cree avec succes vous pouvez vous connectez des a present</p>
            </div>
          <?php endif ?>
					<p>Inscrivez-vous des maintenant</p>
					<form method="POST">
                        <div class="form-group">
							<div class="fxt-transformY-50 fxt-transition-delay-1">
								<input type="text" id="" class="form-control" name="pseudonyme_i" placeholder="Entrez Votre pseudonyme" required="required">
							</div>
						</div>
						<div class="form-group">
							<div class="fxt-transformY-50 fxt-transition-delay-1">
								<input type="email" id="email" class="form-control" name="email_i" placeholder="Entrez Votre Email" required="required">
							</div>
						</div>
						<div class="form-group">
							<div class="fxt-transformY-50 fxt-transition-delay-2">
								<input id="password" type="password" class="form-control" name="password_i" placeholder="Entrez votre mot de passe" required="required">
								<i toggle="#password" class="fa fa-fw fa-eye toggle-password field-icon"></i>
							</div>
						</div>
						<div class="form-group">
							<div class="fxt-transformY-50 fxt-transition-delay-2">
								<input id="password" type="password" class="form-control" name="passwordconfirm_i" placeholder="Confirmer votre mot de passe" required="required">
								<!--<i toggle="#password" class="fa fa-fw fa-eye toggle-password field-icon"></i>-->
							</div>
						</div>
                        <div class="form-group">
							<div class="fxt-transformY-50 fxt-transition-delay-1">
								<input type="file" id="" class="form-control" name="image" accept="image/x-png,image/gif,image/jpeg,image/jpg" required="required">
							</div>
						</div>
						<div class="form-group">
							<div class="fxt-transformY-50 fxt-transition-delay-4">
								<button type="submit" name="submit" class="fxt-btn-fill">Je m'inscris</button>
							</div>
						</div>
                        <div class="fxt-style-line">
                            <div class="fxt-transformY-50 fxt-transition-delay-5">
                                <h3>Vous avez deja un compte ?</h3>
                            </div>
                        </div>
                        <div class="form-control">
							<div class="fxt-transformY-50 fxt-transition-delay-4">
								<a href="login.php"><button type="button" class="fxt-btn-fill" style="background: none;border:1px solid deepskyblue">Connectez-vous</button></a>
							</div>
						</div>
					</form>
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