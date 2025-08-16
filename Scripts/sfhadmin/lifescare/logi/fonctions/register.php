<?php
if(!empty($_POST)){
    extract($_POST);
    $valid=true;
            if(isset($_POST['inscrition'])){
                //$hash
                $hash=password_hash($password, PASSWORD_DEFAULT).

                insert("INSERT INTO users (nom,dates,quartier,email,numero,roles,passwords, VALUE(?,?,?,?,?,?,?)",array(
                    $nom,
                    $dates,
                    $quartier,
                    $email,
                    $numero,
                    3,
                    $hash,

                ));
                header('location: login');
                $_SESSION['register']=1;
                exit();
            }
        }