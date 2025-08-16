<?php

if (isset($_SESSION['formtransfert']) && $_SESSION['formtransfert'] != NULL) {
    inserer_transfert($_SESSION['formtransfert'], $ent);
} else {
    echo "<script language='javascript'>$('div.alertaddregion').show('slow').delay(8000).hide('slow');</script>";
}
?>