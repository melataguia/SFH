<?php

if (isset($_SESSION['formdm']) && $_SESSION['formdm'] != NULL) {
    inserer_dm($_SESSION['formdm'], $ent);
} else {
    echo "<script language='javascript'>$('div.alertaddregion').show('slow').delay(8000).hide('slow');</script>";
}
?>