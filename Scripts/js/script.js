// JavaScript Document

// ------------Initialisation Ajax------------ 
	function getXhr(){
			var xhr = null;
			if(window.XMLHttpRequest) // Firefox et autres
			xhr = new XMLHttpRequest();
			else if(window.ActiveXObject){ // Internet Explorer
			try {
			xhr = new ActiveXObject("Msxml2.XMLHTTP");
			} catch (e) {
			xhr = new ActiveXObject("Microsoft.XMLHTTP");
			}
			}
			else { // XMLHttpRequest non supporté par le navigateur
			alert("Votre navigateur ne supporte pas les objets XMLHTTPRequest...");
			xhr = false;
			}
			return xhr;
		}
		
//--------------Fonctions de verification-----------------	
function verif_input(){
	var grp=document.getElementById("grp_fil").innerHTML;
	var niv=document.getElementById("niv").innerHTML;
	var opt=document.getElementById("option").innerHTML;
	var notify1="Il n'existe aucun groupe de filiere. Creer <a href="+'"gestion_bages_admin.php?page=gest_groupe"'+">ici</a>";
	var notify2="Il n'existe aucun niveau. Creer <a href="+'"gestion_bages_admin.php?page=gest_niveau"'+">ici</a>";
	var notify3="Il n'existe aucune option. Creer <a href="+'"gestion_bages_admin.php?page=gest_option"'+">ici</a>";
	if(grp==notify1||niv==notify2||opt==notify3)
	{ 
		document.getElementById("store_btn").disabled=true;
		document.getElementById("store_btn").style.cursor="wait";
	}
}

function Quit_form()
	{
		window.location="gestion_bages_admin.php";
		document.close();
	}
	
//------------Fonctions Ajax------------------------------

	function del_region(idregion)
	{
		var rsp=confirm("Voulez-vous vraiment supprimer cette region ?");
		if(rsp==true)
		{
			var xhr = getXhr();
			xhr.onreadystatechange = function(){
			if(xhr.readyState == 4 && xhr.status == 200){
			resp = xhr.responseText;
			alert(resp);
			}
			}
			xhr.open("POST","tpstagepages/my_ajax_svr.php",true);
			xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
			idregion = idregion;
			xhr.send("ifreg="+idregion);
		}
		else
		{
			alert("confirm false");
		}
//                pour actualiser
                window.location.reload();
	}
        
        
        //------------Fonctions Ajax------------------------------

	function del_ville(idville)
	{
		var rsp=confirm("Voulez-vous vraiment supprimer cette ville ?");
		if(rsp==true)
		{
			var xhr = getXhr();
			xhr.onreadystatechange = function(){
			if(xhr.readyState == 4 && xhr.status == 200){
			resp = xhr.responseText;
			alert(resp);
			}
			}
			xhr.open("POST","tpstagepages/my_ajax_svr.php",true);
			xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
			idville = idville;
			xhr.send("ifvil="+idville);
		}
		else
		{
			alert("confirm false");
		}
//                pour actualiser
                window.location.reload();
	}
        
	  

	function update_user_down(iduser)
	{
		var rsp=confirm("Voulez-vous vraiment desactiver cet utilisateur ?");
		if(rsp==true)
		{
			var xhr = getXhr();
			xhr.onreadystatechange = function(){
			if(xhr.readyState == 4 && xhr.status == 200){
			resp = xhr.responseText;
			alert(resp);
			}
			}
			xhr.open("POST","tpstagepages/my_ajax_svr.php",true);
			xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
			iduser = iduser;
			xhr.send("ifuserdown="+iduser);
		}
		else
		{
			alert("confirm false");
		}
             window.location.reload();   
	}
     

          function update_user_up(iduser)
	{
		var rsp=confirm("Voulez-vous vraiment activer cet utilisateur ?");
		if(rsp==true)
		{
			var xhr = getXhr();
			xhr.onreadystatechange = function(){
			if(xhr.readyState == 4 && xhr.status == 200){
			resp = xhr.responseText;
			alert(resp);
			}
			}
			xhr.open("POST","tpstagepages/my_ajax_svr.php",true);
			xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
			iduser = iduser;
			xhr.send("ifuserup="+iduser);
		}
		else
		{
			alert("confirm false");
		}
                window.location.reload();
	}
     

//
//function confirm(){
//    var req=confirm("Vous serez d\351connect\351");
//    if(req==true){
//        window.open("index.php?lock","_self");
//    }else{
//        alert("Annul\351");
//    }
//}