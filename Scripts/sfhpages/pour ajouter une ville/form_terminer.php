<?php

if (isset($_SESSION['formville']) && $_SESSION['formville'] != NULL) {
    inserer_ville($_SESSION['formville'],$con);
} else {
    echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(8000).hide('slow');</script>";
}
?>