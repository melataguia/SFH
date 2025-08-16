<?php 
function debug($variable)
{
    echo '<pre>' . print_r($variable, true) . '</pre>';
}

function logged_only()
{
    if(session_status() == PHP_SESSION_NONE)
    {
        session_start();
    }
    if(!isset($_SESSION['email']))
    {
        echo '<script> alert(Vous n\'avez pas le droit d\'acceder a cette page)></script>';
        header('Location: logi/login.php');
        exit();
    }
}