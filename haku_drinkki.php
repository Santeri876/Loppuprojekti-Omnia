<?php 
    session_start(); 
    include('yhteys.php');
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <title>Haku</title>
      <link rel = "stylesheet" href = "muntyyli.css">
</head>
<body>
    <div class = "haut">
        <div class = "ylavalikko9">
        <?php 
            //Haetaan  Navigaatio ja loginit tällä.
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
        <h2>Drinkki haku</h2>
        <div class ="haku">
            <form action="haku_drinkki.php" method="POST">
                <input type="text" name="haut" placeholder="Haku"></input><br><br>
                <input type="radio" name="nappi" value="nimi" checked> </input>
                <label for="nimi">nimi</label><br>
                <input type="radio" name="nappi" value="aines" > </input>
                <label for="aines"> aines </label><br><br>
                <input type="submit" name="hae" value="Hae"></input>
            </form>
        </div>
        <?php
        //Tässä hateaan drinkki nimellä.
        if(isset($_POST['hae'])){
            $haku = $_POST['haut'];
            $valinta = $_POST['nappi'];
            if($valinta == "nimi"){
                $hakusql = "SELECT * FROM drinkki WHERE Nimi LIKE '%$haku%' AND Hyväksy = 1";
                $tulos = $yhteys->query($hakusql);
                //Haetaan Nimi sekä juomalaji tässä painaessa nimi checkboxia.
                if($tulos -> num_rows > 0){
                    while($rivi = $tulos->fetch_assoc()){
                        echo "<p>Nimi:" . $rivi["Nimi"] . "<br></p>" ;
                        echo "<p>Juomalaji:" . $rivi["Juomalaji"] . "<br></p>";
                        
                        $id = $rivi["ReseptiID"];
                        // Lisätään ainesosat ja määrä vielä nimellä haettaessa.
                        $hakusql1 = "SELECT ainesosa.Nimi, drinkkiaine.Määrä FROM ainesosa, drinkkiaine  WHERE ReseptiID = $id AND drinkkiaine.AineID = ainesosa.AineID";
                        $tulos1 = $yhteys->query($hakusql1);
                        if($tulos1 -> num_rows > 0){
                            while($rivit = $tulos1->fetch_assoc()){
                                echo "<p>Ainesosat: " . $rivit["Nimi"] . " - " . $rivit["Määrä"] . "<br></p>";
                            }
                        }
                        echo "Ohje:" . $rivi["Valmistusohje"] . "<br><br>";
                    
                    }
                }
            }
            // Kun valitaan aines checkboxi, se näyttää ainesosien mukaan, kun kirjoitat ainesosa hakukenttään.
            if($valinta == "aines"){
                $haku = $_POST['haut'];
                $hakusql2 = "SELECT DISTINCT drinkki.ReseptiID, drinkki.Nimi, Juomalaji, Valmistusohje FROM drinkki, drinkkiaine, ainesosa WHERE ainesosa.Nimi LIKE '%$haku%' AND drinkki.ReseptiID = drinkkiaine.ReseptiID AND drinkkiaine.AineID = ainesosa.AineID AND Hyväksy = 1";
                $tulos3 = $yhteys -> query($hakusql2);
                if($tulos3 -> num_rows > 0){
                    while($rivi3 = $tulos3->fetch_assoc()){
                        echo "Nimi:" . $rivi3["Nimi"] . "<br>" ;
                        echo "Juomalaji:" . $rivi3["Juomalaji"] . "<br>" ;
                        $id = $rivi3["ReseptiID"];
                        // Hakee tietokannasta määrän ja ainesosan
                        $hakusql4 = "SELECT ainesosa.Nimi, drinkkiaine.Määrä FROM ainesosa, drinkkiaine  WHERE ReseptiID = $id AND drinkkiaine.AineID = ainesosa.AineID";
                        $tulos4 = $yhteys->query($hakusql4);
                        if($tulos4-> num_rows > 0){
                            while($rivi4 = $tulos4->fetch_assoc()){
                                echo "Ainesosat: " . $rivi4["Nimi"] . " - " . $rivi4["Määrä"] . "<br>";
                            }
                        }
                        echo "Ohje: " . $rivi3["Valmistusohje"] . "<br><br>";
                    }
                } 
            }
        }   
     ?>
    </div>  
</body>
</html>
