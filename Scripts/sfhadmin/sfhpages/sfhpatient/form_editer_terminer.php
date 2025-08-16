<?php

if (isset($_SESSION['formpatient']) && $_SESSION['formpatient'] != NULL) {
    update_medecin($_SESSION['formpatient'],$ent);
} else {
    echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(8000).hide('slow');</script>";
}
?>