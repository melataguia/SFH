<?php //

if (isset($_SESSION['formpatient']) && $_SESSION['formpatient'] != NULL) {
    inserer_patient($_SESSION['formpatient'], $ent);
} else {
    echo "<script language='javascript'>$('div.alertaddregion').show('slow').delay(8000).hide('slow');</script>";
}
?>