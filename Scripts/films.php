<?php
session_start();
?>
<html>
<head>
<meta charset="utf-8"/>
<link rel="stylesheet" href="style1.css">
<link rel="stylesheet" href="bootstrap-3.0.0/dist/css/bootstrap.css">
<script src="bootstrap-3.0.0/assets/js/jquery.js">"></script>
<script src="bootstrap-3.0.0/dist/js/bootstrap.min.js"></script>
<script src="bootstrap-3.0.0/assets/js/holder.js"></script>
<title>nos films</title>
<?php
include "connexion.php";
?>
</head>
<body>
	<?php 
	if(!($_SESSION["login"]) || (!$_SESSION["pass"])){
	header('location:page.php');
}

?>
<br>

	
	Bienvenue <?php echo $_SESSION["login"];

?>
	<hr>
<div class="btn-group btn-group-lg"><button class="btn btn-info" title="Films">Accueil</button>

<button class="btn btn-danger" title="infos">  A propos</button>
<button class="btn btn-success" title="Dessins Animes">Loisirs</button>
<button class="btn btn-danger">Curriculum vitae</button>
<button class="btn btn-primary">Parcour S</button>
<button class="btn btn-default">Villes</button>
<a href="page.php?lock">Deconnexion</a>
</div>
<hr>
<br>
<a href="films.php?pages=<?php echo base64_encode('accueil'); ?> " > Découvrez mon espace perso </a><br>

<?php
if(isset($_REQUEST["pages"])){
	$pages= base64_decode($_REQUEST["pages"]).".php";
	if(file_exists("pages")){
		include("pages");
	}
	else{
		echo "page non disponible";
	}
}
	else{
		echo ('Hey');
	}
	?>
	</body>
</html>

<!-- <a href="the.dark.tower.2017.french.bdrip.x264-venue-WwW.Zone-Telechargement.Ws.mkv">The_Dark_Tower_2017</a><br>
<a href="Carrie 2013 FRENCH RERiP BRRiP XviD-CARPEDIEM.avi">Carrie_2013</a><br>
<a href="Flatliners.2017.FRENCH.BDRip.XviD-GZR.avi">Flatiners_2017</a><br>
<a href="John.Wick.Chapter.2.2017.FRENCH.BDRip.XviD-EXTREME.avi">John_Wick_Chapter_2_2017</a><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
<a href="page accueil.html">Page précédente&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;</a> -->

