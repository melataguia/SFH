<?php

if (isset($_SESSION['formpresc']) && $_SESSION['formpresc'] != NULL) {
    inserer_presc($_SESSION['formpresc'], $ent);
} else {
    echo "<script language='javascript'>$('div.alertaddregion').show('slow').delay(8000).hide('slow');</script>";
}
?>