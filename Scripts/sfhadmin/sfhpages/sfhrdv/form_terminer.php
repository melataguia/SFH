<?php

if (isset($_SESSION['formrdv']) && $_SESSION['formrdv'] != NULL) {
    inserer_rdv($_SESSION['formrdv'], $ent);
} else {
    echo "<script language='javascript'>$('div.alertaddregion').show('slow').delay(8000).hide('slow');</script>";
}
?>