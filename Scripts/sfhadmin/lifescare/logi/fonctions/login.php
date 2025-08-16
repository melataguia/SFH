<?php
// on demmare une session
session_start();
// vérification de l'inscription
if(!empty($_POST)){
    extract($_POST);
    $valid=true;
            if(isset($_POST['connexion'])){
            //    on vérifie le username
            $countusername=row("SELECT * FROM users WHERE username=:user",array(
                'user'=>$username
            ));
            if($countusername == 0){
                $valid=false;
                $er_login="Mot de passe ou username incorect";
            }else{