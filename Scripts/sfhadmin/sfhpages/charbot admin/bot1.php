<?php

if (isset($_SESSION['formmedecin']) && $_SESSION['formmedecin'] != NULL) {
    inserer_queries($_SESSION['formmedecin'], $ent);
} else {
    echo "<script language='javascript'>$('div.alertaddregion').show('slow').delay(8000).hide('slow');</script>";
}
?>