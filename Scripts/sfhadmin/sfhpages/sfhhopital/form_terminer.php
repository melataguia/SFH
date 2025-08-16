<?php

if (isset($_SESSION['formhopital']) && $_SESSION['formhopital'] != NULL) {
    inserer_hopital($_SESSION['formhopital'], $ent);
} else {
    echo "<script language='javascript'>$('div.alertaddregion').show('slow').delay(8000).hide('slow');</script>";
}
?>