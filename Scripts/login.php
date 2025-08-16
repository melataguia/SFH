<?php
session_start();
?>
<html>
<head>
<meta charset="utf-8"/>
<link rel="stylesheet" href="style1.css">
<meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style1.css">
       
        <link rel="stylesheet" href="bootstrap-3.0.0/dist/css/bootstrap.css">
         <script src="bootstrap-3.0.0/assets/js/jquery.js">"></script>
    <script src="bootstrap-3.0.0/dist/js/bootstrap.min.js"></script>
    <script src="bootstrap-3.0.0/assets/js/holder.js"></script>
<title>Salut</title></head>
<?php
	include "connexion.php";



	?>

<body>
	<?php
	if(isset($_GET["lock"])){
		session_unset();
		session_destroy();
		header('location:./login.php');
		exit();
	}

	?>
	<?php

	if(isset($_POST["let"])){
	$login= htmlspecialchars(addslashes($_POST["login"]));
	$pass= htmlspecialchars(sha1(addslashes($_POST["pass"])));
	$r= $ent-> query("select *from user where login='".$login."' and pass='".$pass."'") or die(mysqli_error($ent));
	$re= mysqli_num_rows($r);
	if ($re==0){
	echo "<script language='javascript'> alert ('Veuillez entrez le login et le mot de passe admin') </script>";

}
else{
	$req= mysqli_fetch_assoc($r);
	$_SESSION["iduser"] = $req["iduser"];
	$_SESSION["login"] = $req["login"];
	$_SESSION["pass"] = $req["pass"];
	$_SESSION["role"] = $req["role"];
	$_SESSION["etat"] = $req["etat"];
	$_SESSION["prenom"] = $req["prenom"];
	if($_SESSION["login"] && $_SESSION["pass"]){
	if($_SESSION["role"] == "administrateur"){
	header( 'location:films.php');
}
}
}
}
?>
	
	






<div class="loginbox" align="right">
		<img src="tums.jpg" class="img-circle">
		
		<form name="" action="" method="post">
			<fieldset><legend><h1>Login Here</h1></legend></fieldset>
			<p>Login</p>
			<div class="input-group input-group-lg">
					<span class="input-group-addon">
						<i class="glyphicon glyphicon-user"></i>
					</span>
				<input type="text" name="login" class="form-control" placeholder="username">
			</div>
			<p>Mot de Passe</p>
			<div class="input-group input-group-lg">
					<span class="input-group-addon">
						<i class="glyphicon glyphicon-lock"></i>
					</span>
				<input type="password" name="pass" class="form-control" placeholder="password">
			</div>
			<br>
			<p>
				<input type="submit" name="let" value="Envoyer">
				<input type="reset" value="Annuler">
			</p>
			<br><fieldset><legend></legend></fieldset>
			<a href="inscription.php">
				<p class="cpte">Vous n'avez pas de compte?</p>
			</a>
		</form>
	</div>
	
</body>
</html>