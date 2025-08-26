<?php session_start(); 
    $_SESSION["i"] = "2";
    include('yhteys.php');
    include_once("naviGuest.php");
   
?>
<!DOCTYPE html>
<html lang ="fi">
<head>
    <meta charset="UTF-8">
    <title></title>
      <link rel ="stylesheet" href ="muntyyli.css">
</head>

<body>
    
    <div class ="kirjautuminen">
        
    
        <h2>Kirjaudu </h2>
        <form method="POST">
            <input type ="text" name="kayttaja" placeholder="Kayttaja" > </input><br><br>
            <input type ="password" name="salis" placeholder="salasana"> </input><br><br>
            <input type ="submit"  name = "kirjaudu"></input>
        </form>
        <?php
        // Tehdään login sivu, jolla saadaan luotua kirjautumis sivu, johon voi  kirjautua 3 eri käyttäjällä vierailijalla, käytäjällä ja adminilla.
        if (isset($_POST["kirjaudu"])){
            $kayttis = $_POST["kayttaja"];
            $salasana = $_POST["salis"];
            // Katsotaan, että salasana ja user täsmäävät tietokannassa olevia.
            $hakevasql = "SELECT * from kayttaja where käyttäjätunnus = '{$kayttis}' and salasana = '{$salasana}'";
            $tulos = $yhteys-> query($hakevasql);
            if($tulos -> num_rows>0){
                ?>
            <div class = "ylavalikoitua">
                    <?php
                    $rivi = $tulos -> fetch_assoc();
                    $_SESSION['i'] = $rivi['rooli'];
                    // Ohjaa kirjautuessa haku sivulle suoraan.
                    header('Location: haku_drinkki.php');
                }
                else{
                    echo"<p> käyttäjä tai salasana oli väärin< /p>";
                }
                ?>
            </div>    
                
            <?php   
        }
            ?>
    </div>
</body>
</html>
