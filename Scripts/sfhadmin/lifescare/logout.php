<?php
session_start();
session_destroy();
$_SESSION = [];
header("Location: Acceuil1.php");