<?php   session_start(); 
    include 'yhteys.php'
    
?>
<!DOCTYPE html>
<html lang ="fi">
<head>
    <meta charset="UTF-8">
    <title>Tietosuoja sivusto</title>
    <link rel="stylesheet" href="muntyyli.css">
    
</head>
<body>
    <div class ="tietosuoja">
        <div class="ylavalikko3">
            <?php 
            // haetaan oikea navi sivusto.
                if(isset($_SESSION['i'])){
                    if($_SESSION['i'] == 1){
                        include_once('naviAdmin.php');
                    }
                    elseif($_SESSION['i'] == 0){
                        include_once('naviUser.php');
                    }
                    elseif($_SESSION['i'] == 2){
                        include_once "naviGuest.php";
                    }
                    else{
                        header("login.php");
                    }
                }
                else{
                    header("login.php");
                }
            ?>
            
        </div>

        <h1> Tietosuojaseloste</h1>
    
        
        <h2> Rekisterin Nimi </h2>
    
        
        <p>Drinkkiarkiston käyttäjärekisteri.</p>
    
        <h2> Rekisterinpitäjä </h2>
        
        <p>Espoon seudun kuntakoulutusyhtymä Omnia</p>
        <p>Upseerinkatu 11</p>
        <p>Leppävaara, Espoo</p>
    
        <h2>Yhteyshenkilö rekisteriä koskevissa asioissa </h2>
        
        <p>Santeri Kivistö</p>
        <p>040 1389169</p>
        <p> 800046758@omnia.fi</p>
        
        <h2> Henkilötietojen käsittelyn tarkoitus ja oikeusperuste </h2>
    
        <p>Drinkkiarkiston tarkoituksena on harjoitella ohjelmoimaan rekisteri ja ylläpitämään sitä. </p>
        <p>Henkilötietojen käsittelyn oikeusperusteena on rekisteröidyn suostumus.</p>
    
        <h2>Rekisterin tietosisältö</h2>
        
        
        <p>Rekisteriin tallennetaan sähköpostiosoitteesi.</p>
        <h2>Säännönmukaiset tietolähteet</h2>
        <p>Tieto saadaan käyttäjältä itseltään.</p>
        <h2>Tietojen säännönmukaiset luovutukset</h2>
        <p>Henkilötietojen käsittelijänä toimii Omnia opiskelija.</p>
        <p>Tietoja ei luovuteta suoramarkkinointia ja -mielipide tai markkinatutkimusta varten.</p>
        <h2>Tietojen säilytysaika</h2>
        <p>Henkilötietoja säilytettään niin kauan kuin on kirjautuneena käyttäjänä drinkkiarkistossa. </p>
        <p>Henkilötiedot poistetaan ja virheelliset tiedot, kun opiskelija valmistuu tai drinkkiarkistoa ei ole enää olemassa.</p>
        <h2>Tietojen siirto EU:n tai ETA:n ulkopuolelle</h2>
        <p>Henkilötietojen käsittely tapahtuu EU/ETA-alueella. </p>
        <p>Henkilötietoja ei tulla siirtämään kolmansiin maihin.</p>
        <h2>Rekisterin suojauksen perusteet</h2>
        <p>Henkilötietoja säilytetään luottamuksellisena.</p>
        <p>Rekisteriin tallennetut tiedot on suojattu tietoturvallisesti ja niitä voi katsoa vain drinkkiarkiston opiskelija eli rekisterin pitäjä.</p>
        <p>Rekisterinpitäjän laitteisto on suojattu palomuurilla sekä riittävillä tietosuojaratkaisuilla.</p>
        <p>Rekisteritiedot sijaitsevat Suomessa sijaitsevilla palvelimilla.</p>
        
        <h2>Muut rekisteröidyn oikeudet</h2>
        <p>Oikeus pyytää pääsy käsiin sinua koskeviin henkilötietoihin ja voit käyttää tätä kohtuulisin väliajoin.</p>
        <p>Oikeus pyytää tietojesi oikaisemista tai poistamista. Sinulla on oikeus saada henkilötietosi poistetuksi sen jälkeen, kun niitä ei enää tarvita siihen tarkoitukseen.</p>
        <p>Oikeutesi pyytää käsittelyn rajoittamista, kuten tietojen siirtoa toiseen järjestelmään sekä käyttäjien pääsyn estämistä tiettyihin henkilötietoihin ja julkaistujen tietojen väliaikaiseenpoistamiseen verkkosivuilta.</p>
        <p>Oikeus vastustaa käsittelyä, kun tietojasi käsitellään oikeutetun edun perusteella.</p> 
        <p>Sinulla oikeus vastustaa suoramarkkinointia.</p>
        <p>Sinulla on oikeus tehdä valitus valvontaviranomaisille.</p>
        <p>Olethan tarvittaessa yhteydessä rekisterinpitäjään:</p>
        <p>800046758@omnia.fi</p>
        <br><br>
        <div id="linkki">
            <a href="http://localhost/loppuprojekti/rekisterir%c3%b6inti.php">Täältä pääset takaisin rekisteröinti sivustoon</a>
        </div>
    </div>
</body>