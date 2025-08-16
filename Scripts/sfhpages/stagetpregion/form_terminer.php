<?php

if (isset($_SESSION['formregion']) && $_SESSION['formregion'] != NULL) {
    inserer_region($_SESSION['formregion'], $con);
} else {
    echo "<script language='javascript'>$('div.alertaddregion').show('slow').delay(8000).hide('slow');</script>";
}
?>