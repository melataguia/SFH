<?php

if (isset($_SESSION['formuser']) && $_SESSION['formuser'] != NULL) {
    inserer_user($_SESSION['formuser'], $con);
} else {
    echo "<script language='javascript'>$('div.alertaddregion').show('slow').delay(8000).hide('slow');</script>";
}
?>