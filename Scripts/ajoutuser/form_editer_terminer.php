<?php

if (isset($_SESSION['formusere']) && $_SESSION['formusere'] != NULL) {
    update_user($_SESSION['formusere'],$con);
} else {
    echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(8000).hide('slow');</script>";
}
?>