<?PHP
    $con = mysql_connect ("localhost", "root", "") ;
    si (! $con)
    {
    die("ne pourrait pas se relier : ". mysql_error ());
    }

    mysql_select_db ("sfhm", $con) ;
    //en stocke la date du jour dans la variable $date_inscri

    $sql=" INSERT INTO `contact` (`idcontact`, `nom`, `email`, `objet`, `message`)
    VALUES
    ('','$_POST[nom]','$_POST[email]','$_POST[objet]','$_POST[message]')";

    if (!mysql_query($sql,$con))
    {
    die('impossible d’ajouter cet enregistrement : ' . mysql_error());
    }
    echo "L’enregistrement est ajouté ";