

<div class="modal fade" id="modalfrom" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-popup" style="background-color: #ffd777">
            <a href="#" class="close-link"><i class="icon_close_alt2"></i></a>
            <center>
                <h3>Cr&eacute;er un utilisateur</h3>
                <form id="inscrip_client_form" action="#" class="form-signin" method="post" style="margin: 30px">
                    <input type="text" name="nomcl" id="nomcl" placeholder="nom" class="form-control form-white"
                           required="" class="validate[required,custom[onlyLetterSp]] text-input form-control" /></br>
                    <input type="text" name="prenomcl" id="prenomcl" class="form-control form-white" required="" 
                           placeholder="Pr&eacute;nom" class="validate[custom[onlyLetterSp]] text-input form-control" /></br>
                    <input type="text" name="telcl" id="telcl" class="form-control form-white" required="" 
                           placeholder="T&eacute;l&eacute;phone" class="validate[custom[phone]] text-input form-control" /></br>
                    <input type="text" name="cnicl" id="cnicl" class="form-control form-white" required="" 
                           placeholder="CNI" class="validate[required,custom[onlyNumber]] text-input form-control" /></br>
                    <input type="text" name="logincl" id="logincl" class="form-control form-white" required=""  
                           placeholder="login" class="validate[required,custom[onlyLetterSp]] text-input form-control" /></br>
                    <input type="email" name="emailcl" id="emailcl" class="form-control form-white" required=""
                           placeholder=" E-mail" class="validate[custom[email]] text-input form-control" /></br>
                    <select name="role" class="form-control" required="" placeholder="Entrez votre fonction">
                        <option value="">invite</option>
                        <option value="">administrateur</option>  
                    </select><br><br>
                    <input type="password" name="passcl1" id="passcl1" class="form-control form-white" required=""
                           placeholder="mot de passe" class="validate[required] text-input form-control" /></br>
                    <input type="password" name="passcl2" id="passcl2" class="form-control form-white" required=""
                           placeholder="confirmer le mot de passe" class="validate[required,equals[passcl1]] text-input form-control" /></br>
                    <button class="btn text-muted text-center btn-warning" name="inscriptiontramsec" type="submit">
                        <i class="icon-check"></i> Enregistrer</button>
                </form
            </center>
        </div>
    </div>

</div>