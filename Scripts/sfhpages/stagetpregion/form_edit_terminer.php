<?php

if (isset($_SESSION['formregione']) && $_SESSION['formregione'] != NULL) {
    update_region($_SESSION['formregione'],$con);
} else {
    echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(8000).hide('slow');</script>";
}
?>