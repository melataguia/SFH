<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="stylemaladie.css">
	<title>Maladies courantes: conseils des medecins de HEALTH CENTRE</title>
</head>
<body>
   <header>
   <a href="index1.php"> <span>HEALTH CENTRE</span></a>
      <span><em class="fa fa-align-justify"></em></span>
   </header>
   <div class="header">
      <span>Médecins généralistes et spécialistes, rejoignez l’équipe médicale HEALTH CENTRE, au service</span>
      <span>du patient. <a href="">En savoir plus</a> ?</span>
   </div>      
   <h4>Conseils médicaux</h4>
   <div class="note">
      <span>Quelques conseils sur les</span>
      <span>pathologies les plus courantes</span>
      <div>
         <p>Retrouvez tous les conseils de notre équipe médicale pour se prémunir des maladies les plus courantes et vous aider dans leur traitement.</p>
      </div>

   </div>
   <div class="container">
   <div class="liste">
      <ul>
      <h2>infections Inflammatoire</h2>
      <li><a href="angine.php"> Angine</a></li>
      <li><a href="appendicite.php"> Appendicite</a></li>
      <li><a href="#bronchiolite">Bronchiolite</a></li>
      <li><a href="#coqueluche">Coqueluche</a></li>
      <li><a href="#cystite">Cystite</a></li>
      <li><a href="#dengue">Dengue</a></li>
      <li><a href="#fièvre">Fièvre</a></li>
      <li><a href="#grippe">Grippe</a></li>
      <li><a href="#infectionurinaire">Infection urinaire</a></li>
      <li><a href="#laryngite">Laryngite</a></li>
      <li><a href="#mauxdegorge">Maux de gorge</a></li>
      <li><a href="#oreillons">Oreillons</a></li>
      <li><a href="#otite">Otite</a></li>
      <li><a href="#rhino-pharyngite">Rhino-pharyngite</a></li>
      <li><a href="#rhumeettoux">Rhume et toux</a></li>
      <li><a href="#saignementdenez">Saignement de nez</a></li>
      <li><a href="#sinusounezbouché">Sinus ou nez bouché</a></li>
      <li><a href="#tendinite">Tendinite</a></li>

      </ul>
   </div>

      <div class="liste">
         <ul>
            <h2>Affections de la peau</h2>
         <li><a href="#acné">Acné</a></li>
         <li><a href="#eczGale">EczGale</a></li>
         <li><a href="#boutondefièvre">Bouton de fièvre</a></li>
         <li><a href="#kératosepilaire">Kératose pilaire</a></li>
         <li><a href="#mycoses">Mycoses</a></li>
         <li><a href="#panaris">Panaris</a></li>
         <li><a href="#pelade">Pelade</a></li>
         <li><a href="#pétéchies">Pétéchies</a></li>
         <li><a href="#piquresd’insectes">Piqures d’insectes</a></li>
         <li><a href="#pityriasisrosédeGibert">Pityriasis rosé de Gibert</a></li>
         <li><a href="#onglesincarnés">Ongles incarnés</a></li>
         <li><a href="#psoriasis">Psoriasis</a></li>
         <li><a href="#rougeole">Rougeole</a></li>
         <li><a href="#scarlatine">Scarlatine</a></li>
         <li><a href="#varicelle">Varicelle</a></li>
         <li><a href="#verrues">Verrues</a></li>
         <li><a href="#verrueplantaire">Verrue plantaire</a></li>
         <li><a href="#vitiligo">Vitiligo</a></li>
         <li><a href="#urticaire">Urticaire</a></li>
         <li><a href="#zona">Zona</a></li>

         </ul>
      </div>

      <div class="liste">
         <ul>
         <h2>Infections Sexuelles</h2> 
         <li><a href="#ist">Infections Sexuellement Transmissibles</li>
         <li><a href="#condylomes">Condylomes</a></li>
         <li><a href="#chlamydia">Chlamydia</a></li>
         <li><a href="#gonorrhée">Gonorrhée</a></li>
         <li><a href="#hépatiteB">Hépatite B</a></li>
         <li><a href="#hépatiteC">Hépatite C</a></li>
         <li><a href="#herpèsgénital">Herpès génital</a></li>
         <li><a href="#morpions">Morpions</a></li>
         <li><a href="#vih">VIH</a></li>
         <li><a href="#syphilis">Syphilis</a></li>

         </ul>
      </div>



      <div class="liste">
         <ul>
                     
         <h2>Infections oculaires</h2>
         <li><a href="#cataract">Cataracte</a></li>
         <li><a href="#conjonctivite">Conjonctivite</a></li>
         <li><a href="#oeilrouge">Oeil rouge et infection oculaire</a></li>
         <li><a href="#orgelets">Orgelets</a></li>
         <li><a href="#uvéite">Uvéite</a></li>
         </ul>
      </div>


      <div class="liste">
         <ul>
            <h2>Santé de l'homme</h2> 
         <li><a href="#uvéite">Uvéite</a></li>
         <li><a href="#ejaculationprécoce">Ejaculation précoce</a></li>
         <li><a href="#impuissance">Impuissance</a></li>
         <li><a href="#infectionrinairehomme">Infection urinaire chez l'homme</a></li>
         <li><a href="#hypertrophieBénignedeProstate">Hypertrophie Bénigne de Prostate</a></li>
         <li><a href="#phimosis">Phimosis</a></li>
         </ul>
      </div>


      <div class="liste">
         <ul>
                     
         <h2>Santé de l'enfant</h2>
         <li><a href="#cdn">Coliques du nourrisson</a></li>
         <li><a href="#fcl">Fièvre chez l'enfant</a></li>
         <li><a href="#ide">IMC de l'enfant</a></li>
         <li><a href="#rubéole">Rubéole</a></li>
         </ul>
      </div>


      <div class="liste">
         <ul>
         <h2>Troubles dys</h2>
         <li><a href="#dyslexie">Dyslexie</a></li>
         <li><a href="#dyspraxie">Dyspraxie</a></li>
         </ul>
      </div>


      <div class="liste">
         <ul>
                     
            <h2>Maladies digestives</h2> 
         <li><a href="#ber">Brûlures d’estomac et reflux</a></li>
         <li><a href="#constipation">Constipation</a></li>
         <li><a href="#calculsbiliaires">Calculs biliaires</a></li>
         <li><a href="#diarrhée">Diarrhée</a></li>
         <li><a href="#flatulences">Flatulences</a></li>
         <li><a href="#fécalome">Fécalome</a></li>
         <li><a href="#gea">Gastro entérite aiguë</a></li>
         <li><a href="#herniehiatale">Hernie hiatale</a></li>
         <li><a href="#hémorroïdes">Hémorroïdes</a></li>
         <li><a href="#ia">Intoxication Alimentaire</a></li>
         <li><a href="#maladiecœliaque">Maladie cœliaque</a></li>
         <li><a href="#nausée">Nausée</a></li>
         <li><a href="#sii">Syndrome de l'intestin irritable</a></li>
         <li><a href="#ude">Ulcère de l'estomac</a></li>
         </ul>
      </div>



      <div class="liste">
         <ul>
            <h2>Santé des Femmes</h2> 
         <li><a href="#ménorrhée">Aménorrhée</a></li>
         <li><a href="#contraception">Contraception</a></li>
         <li><a href="#dysménorrhée">Dysménorrhée</a></li>
         <li><a href="#endométriose">Endométriose</a></li>
         <li><a href="#ménopause">Ménopause</a></li>
         <li><a href="#mycosevaginale">Mycose vaginale</a></li>
         <li><a href="#SOPK">SOPK</a></li>
         <li><a href="#spm">Syndrome pré-menstruel</a></li>
         <li><a href="#utérusrétroversé">Utérus rétroversé</a></li>
         <li><a href="#vaginite">Vaginite</a></li>
         <li><a href="#vulvovaginiteatrophique">Vulvovaginite atrophique</a></li>
         </ul>
      </div>


      <div class="liste">
         <ul>
            <h2>Santé Mentale</h2>
         <li><a href="#ast">Aide au sevrage tabagique</a></li>
         <li><a href="#anorexie">Anorexie</a></li>
         <li><a href="#anxiété">Anxiété</a></li>
         <li><a href="#boulimie">Boulimie</a></li>
         <li><a href="#dépression">Dépression</a></li>
         <li><a href="#dyspraxie">Dyspraxie</a></li>
         <li><a href="#phobie">Phobie</a></li>
         <li><a href="#stress">Stress</a></li>
         <li><a href="#spt">Stress post-traumatique</a></li>
         <li><a href="#surconsommationdalcool">Surconsommation d'alcool</a></li>
         <li><a href="#tca">TCA</a></li>
         <li><a href="#tdah">TDAH</a></li>
         <li><a href="#toc">TOC</a></li>
         <li><a href="#troulesbipolaire">Troubles bipolaires</a></li>
         <li><a href="#maladiedalzheimer">Maladie d'Alzheimer</a></li>
         </ul>
      </div>

      <div class="liste">
         <ul>
                     
         <h2>Troubles hormonaux</h2>
         <li><a href="#diabète">Diabète</a></li>
         <li><a href="#goitre">Goitre</a></li>
         <li><a href="#hypoglycémie">Hypoglycémie</a></li>
         <li><a href="#hypothyroïdie">Hypothyroïdie</a></li>
         <li><a href="#problèmedeThyroïde">Problème de Thyroïde</a></li>
                  </ul>
      </div>

      <div class="liste">
         <ul>
         <h2>Douleurs diverses</h2>
         <li><a href="#abcèsdentaire">Abcès dentaire</a></li>
         <li><a href="#aphtes">Aphtes</a></li>
         <li><a href="#arthrose">Arthrose</a></li>
         <li><a href="#coliqueNéphrétique">Colique Néphrétique</a></li>
         <li><a href="#crampes">Crampes</a></li>
         <li><a href="#extinctiondevoix">Extinction de voix</a></li>
         <li><a href="#fibromyalgie">Fibromyalgie</a></li>
         <li><a href="#laGoutte">La Goutte</a></li>
         <li><a href="#lombalgi">Lombalgie</a></li>
         <li><a href="#lumbago">Lumbago</a></li>
         <li><a href="#maldetête">Mal de tête</a></li>
         <li><a href="#migraine">Migraine</a></li>
         <li><a href="#sciatique">Sciatique</a></li>
         <li><a href="#scoliose">Scoliose</a></li>
         </ul>
      </div>

      <div class="liste">
         <ul>
            <h2>Affections diverses</h2> 
         <li><a href="#anémie">Anémie</a></li>
         <li><a href="#avc">Accident Vasculaire Cérébral (AVC)</a></li>
         <li><a href="#allergiescroisées">Allergies croisées</a></li>
         <li><a href="#apnéedusommeil">Apnée du sommeil</a></li>
         <li><a href="#sea">Signes évocateurs d’allergie</a></li>
         <li><a href="#cholésterol">Cholésterol</a></li>
         <li><a href="#chutedecheveux">Chute de cheveux</a></li>
         <li><a href="#coronavirus">Coronavirus - Covid-19</a></li>
         <li><a href="#ha">Hypertension artérielle</a></li>
         <li><a href="#hypothermie">Hypothermie</a></li>
         <li><a href="#insolation">Insolation</a></li>
         <li><a href="#jetlag">Jetlag</a></li>
         <li><a href="#mdt">Mal des transports</a></li>
         <li><a href="#mononucléose">Mononucléose</a></li>
         <li><a href="#poux">Poux</a></li>
         <li><a href="#tds">Trouble du sommeil</a></li>
         <li><a href="#sdr">Syndrome de Raynaud</a></li>
         </ul>
      </div>



      <div class="liste">
         <ul>
            
            Suivis
         <li><a href="#imc">IMC</a></li>
         <li><a href="#renouvellementd’ordonnance">Renouvellement d’ordonnance</a></li>
         <li><a href="#srl">Suivi de résultats de laboratoire</a></li>
         </ul>
      </div>

   </div>
<footer>
   <div>
      <strong>Vous souffrez de l'une de ces <br> maladies ?</strong><br> Vous pensez souffrir de l'une de ces pathologies et souhaiter beneficier d'un avis medical ? Sur HEALTH CENTRE, consultez un medecin en message et recevez un diagnostic medical et obtenez une ordonance en cas de besoin
   </div>
<button type="button"><a href="index1.php">Consulter un medecin en ligne</a></button>
</footer>
</body>
</html>