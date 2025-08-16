<?php

if (isset($_SESSION['formdm']) && $_SESSION['formdm'] != NULL) {
    update_dm($_SESSION['formdm'],$ent);
} else {
    echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(8000).hide('slow');</script>";
}
?>