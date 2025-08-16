<?php

if (isset($_SESSION['formedecin']) && $_SESSION['formedecin'] != NULL) {
    inserer_medecin($_SESSION['formedecin'], $ent);
} else {
    echo "<script language='javascript'>$('div.alertaddregion').show('slow').delay(8000).hide('slow');</script>";
}
?>