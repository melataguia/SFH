<?php

if (isset($_SESSION['formpaie']) && $_SESSION['formpaie'] != NULL) {
    inserer_paie($_SESSION['formpaie'], $ent);
} else {
    echo "<script language='javascript'>$('div.alertaddregion').show('slow').delay(8000).hide('slow');</script>";
}
?>