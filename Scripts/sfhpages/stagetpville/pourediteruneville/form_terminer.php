<?php
if (isset($_SESSION['formvillee']) && $_SESSION['formvillee'] != NULL) {
    update_ville($_SESSION['formvillee'],$con);
} 
else {
    echo "<script language='javascript'>$('div.alertaddnull').show('slow').delay(8000).hide('slow');</script>";
}
?>