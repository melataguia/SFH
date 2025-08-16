<?php

if (isset($_SESSION['forphar']) && $_SESSION['forphar'] != NULL) {
    update_pharmacie($_SESSION['forphar'],$ent);
} else {
    echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(8000).hide('slow');</script>";
}
?>