<html>   
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Ajout utilisateur</title>
        <meta name="description" content="Free Bootstrap Theme by BootstrapMade.com">
        <meta name="keywords" content="free bootstrap themes,  free bootstrap, free website ">

        <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Open+Sans|Raleway|Candal">
        <link rel="stylesheet" type="text/css" href="../css/font-awesome.min.css">
        <link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
        <link rel="stylesheet" type="text/css" href="../css/style.css">
        <script src="../css/bootstrap.min.js"></script>
        <script src="../css/holfder.js"></script>
    </head>
    <body>
    
        <div class="forme row">
            


                <form name="" action="" method="post">
                    <br>
                    <fieldset><legend><h2><center style="font-family: 'time new roman'; color:grey;">Inscription</center></h2></legend></fieldset>
                    
                            <div class="col-sm-6">
                    
                        
                                <tr>

                                    <td>Nom</td><td><div class="input-group input-group">
                                            <span class="input-group-addon">
                                                <i class="fa fa-user"></i>
                                            </span><input type="text" name="nomuser" placeholder="nom" required="" class="form-control"></div> </td>
                                </tr> 
                                <tr>
                                    <td>Prenom </td> <td><div class="input-group input-group">
                                            <span class="input-group-addon">
                                                <i class="fa fa-user"></i>
                                            </span><input type="text" name="prenomuser" placeholder="prenom" required="" class="form-control"> </div></td> 
                                </tr>
                                <tr>
                                    <td>Email </td> <td><div class="input-group input-group">
                                            <span class="input-group-addon">
                                                <i class="fa fa-envelope"></i>
                                            </span><input type="email" name="email" placeholder="adresse email" required="" class="form-control"></div> </td> 
                                </tr>
                                <tr>
                                     <td><label for="sexe">Sexe</label></td>
                                    <td><div class="input-group input-group">
                                            <span class="input-group-addon">
                                                <i class="fa fa-"></i>
                                            </span><select name="sexe" class="form-control">
                                                <option>Masculin</option>
                                                <option>Feminin</option>
                                        
                                        
                                            </select></div></td>
                                </tr>
                                <tr>
                                    <td>Telephone</td><td><div class="input-group input-group">
                                            <span class="input-group-addon">
                                                <i class="fa fa-phone"></i>
                                            </span><input type="tel" name="telephone" placeholder="telephone" required="" class="form-control"></div></td>
                                </tr>
                                <tr>
                                    <td>Date de naissance</td><td><div class="input-group input-group">
                                            <span class="input-group-addon">
                                                <i class="fa fa-birthday-cake"></i>
                                            </span><input type="date" name="dateNaissance" placeholder="name" required="" class="form-control"></div></td>
                                </tr>
                                <tr>
                                    <td>Login</td>
                                    <td><div class="input-group input-group">
                                            <span class="input-group-addon">
                                                <i class="fa fa-user-circle"></i>
                                            </span>
                                            <input type="text" name="login" class="form-control" placeholder="username">
                                        </div> </td>
                                </tr>
                            </div>
                            <div class="col-sm-6">
                                <tr>

                                    <td>Mot de passe</td><td> <div class="input-group input-group">
                                            <span class="input-group-addon">
                                                <i class="fa fa-lock"></i>
                                            </span><input type="password" name="pwd" placeholder="mot de passe" required=""class="form-control"></div></td>
                                </tr>
                                <tr>

                                    <td>Confirmer votre mot de passe</td><td> <div class="input-group input-group">
                                            <span class="input-group-addon">
                                                <i class="fa fa-lock"></i>
                                            </span><input type="password" name="pwd" placeholder="mot de passe" required="" class="form-control"></div></td>
                                </tr>
                                <tr>
                                    <td><label for="pays">Votre Pays:</label></td>
                                    <td><div class="input-group input-group">
                                            <span class="input-group-addon">
                                                <i class="fa fa-home"></i>
                                            </span><select name="pays" id="pays" required="" class="form-control">
                                                <optgroup label="Afrique" >
                                                    <option value="Algerie">Algerie</option>
                                                    <option value="Angola">Angola</option>
                                                    <option value="Cameroun" selected>Cameroun</option>
                                                    <option value="Congo">Congo</option>
                                                    <option value="Gabon">Gabon</option>
                                                    <option value="Guinée">Guinée</option>
                                                    <option value="RDC">RDC</option>
                                                    <option value="Rwanda">Rwanda</option>
                                                    <option value="Somalie">Somalie</option>
                                                    <option value="Tanzanie">Tanzanie</option>
                                                </optgroup>
                                                <optgroup label="Asie">
                                                    <option value="Chine">Chine</option>
                                                    <option value="Japon">Japon</option>
                                                    <option value="Corée">Corée</option>
                                                </optgroup>
                                                <optgroup label="Europe">
                                                    <option value="Angleterre">Angleterre</option>
                                                    <option value="Belgique">Belgique</option>
                                                    <option value="Espagne">Espagne</option>
                                                    <option value="France">France</option>
                                                    <option value="RDC">Nouvelle-Zélande</option>
                                                    <option value="Pays-bas">Pays-bas</option>
                                                    <option value="Paraguay">Paraguay</option>
                                                    <option value="Portugal">Portugal</option>
                                                </optgroup>
                                            </select></div></td>
                                </tr> 
                                <tr>
                                    <td><label for="hopital">Choisissez un hopital:</label></td>
                                    <td><div class="input-group input-group">
                                            <span class="input-group-addon">
                                                <i class="fa fa-hospital-o"></i>
                                            </span><select name="hopital" id="hopital" required="" class="form-control">
                                                <optgroup label="Cameroun">

                                                    <option value="hopital central de yaounde" selected>hopital central de yaounde</option>
                                                    <option value="hopital regional bafoussam">hopital regional bafoussam</option>
                                                    <option value="hopital de district de dschang">hopital de district de dschang</option>


                                                </optgroup>
                                                <optgroup label="cote d'ivoire">

                                                    <option value="chu d'abidjan">chu d'abidjan</option>
                                                    <option value="hopital deux plateaux d'abidjan">hopital deux plateaux d'abidjan</option>
                                                </optgroup>
                                                <optgroup label="gabon">

                                                    <option value="chu de libreville">chu de libreville</option>
                                                    <option value="hopital general de libreville">hopital general de libreville</option>
                                                </optgroup>
                                            </select></div></td>
                                </tr> 
                                <tr>
                                
                                    <td><label for="desc">Commentaire</label></td><br>
                                    <td><textarea name="descript" cols="40" rows="5" title="hello" id="desc" class="form-control" placeholder="Dites nous quelque chose sur votre Santé">
                                        </textarea></td>
                              
                                </tr> <br>
                                <tr>

                                    <td><input type="submit" name="let" value="Envoyer" class="btn btn-success"></td>
                                        <td><button  class="btn btn-danger" data-dismiss="modal">Annuler</button></td>
                                    

                                </tr>

                            </div>
                    
                        
                    
                            
                            

                </form>
            </div>





            <script src="../js/jquery.min.js"></script>
            <script src="../js/jquery.easing.min.js"></script>
            <script src="../js/bootstrap.min.js"></script>
            <script src="../js/custom.js"></script>
            <script src="../contactform/contactform.js"></script>
    </body>
    
</html>
