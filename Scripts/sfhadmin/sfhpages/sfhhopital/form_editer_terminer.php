<?php

if (isset($_SESSION['formhopital']) && $_SESSION['formhopital'] != NULL) {
    update_hopital($_SESSION['formhopital'],$ent);
} else {
    echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(8000).hide('slow');</script>";
}
?>