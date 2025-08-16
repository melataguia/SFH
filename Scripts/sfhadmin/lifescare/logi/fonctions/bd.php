<?php 
        try{
           $bd=new PDO('mysql:host=localhost;dbname=user','root','', 
           array(
                PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES UTF8',
                PDO::ATTR_ERRMODE=>PDO::ERRMODE_WARNING
                )); 
        }catch(PDOException $e)
            {
                    die('Erreur de connection a la base de donnée veillez contactez le 6909911080 ou actualiser la page à nouveau');
            }

             function query($sql,$data=array()){
                global $bd;
                $article=$bd->prepare($sql);
                $article->execute($data);
                return $article->fetchAll(PDO::FETCH_OBJ);
            }
            function insert($sql,$data=array()){
                global $bd;
                $article=$bd->prepare($sql);
                $article->execute($data);
                return $article;
            }
            
             function row($sql,$data=array()){
                global $bd;
                $article=$bd->prepare($sql);
                $article->execute($data);
                $totale=$article->rowCount();
                return $totale;
            }