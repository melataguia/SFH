<?php

if (isset($_SESSION['formtransfert']) && $_SESSION['formtransfert'] != NULL) {
    update_transfert($_SESSION['formtransfert'],$ent);
} else {
    echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(8000).hide('slow');</script>";
}
?>