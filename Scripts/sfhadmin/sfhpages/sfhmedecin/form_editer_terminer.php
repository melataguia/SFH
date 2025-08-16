<?php

if (isset($_SESSION['formmedecin']) && $_SESSION['formmedecin'] != NULL) {
    update_medecin($_SESSION['formmedecin'],$ent);
} else {
    echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(8000).hide('slow');</script>";
}
?>