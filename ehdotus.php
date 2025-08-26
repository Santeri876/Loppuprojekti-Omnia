<?php 
session_start();
    include_once('yhteys.php');
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
      <link rel="stylesheet" href="muntyyli.css">
    <title> Ehdota drinkki</title>
    
</head>
<body>

    <div class="resepti">
        <div class="ylavalikko5">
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
        <form action = "ehdotus.php" method="post" >
            <h2>Reseptin lisays<h2>
        <label for = "nimi"></label>
        <input type = "text" name="nimi" placeholder="Nimi"><br><br>
        <label for = "juoma"></label>
        <input type = "text" name="juoma" placeholder="juomalaji"><br><br>
        <p>Raaka-aine:</p>
        <select name = "aine1">
        <?php
            $haku = "SELECT * FROM ainesosa"; 
            $tulos = $yhteys->query($haku);     
            while ($rivi = $tulos->fetch_assoc()) {
                echo "<option value='{$rivi["AineID"]}'>{$rivi["Nimi"]}</option>";
            }
            
        ?>
        </select >
        <br>
        <select name="aine2">
        <?php
            $haku = "SELECT * FROM ainesosa"; 
            $tulos = $yhteys->query($haku);     
            while ($rivi = $tulos->fetch_assoc()) {
                echo "<option value='{$rivi["AineID"]}'>{$rivi["Nimi"]}</option>";
            }
            
        ?>
        </select>
        <br>
        <select name = "aine3">
        <?php
            $haku = "SELECT * FROM ainesosa"; 
            $tulos = $yhteys->query($haku);     
            while ($rivi = $tulos->fetch_assoc()) {
                echo "<option value='{$rivi["AineID"]}'>{$rivi["Nimi"]}</option>";
            }
            
        ?>
        </select>
            <p>Raaka-aineen määrä:</p>
            <input type="text" name ="1" placeholder = "Raaka aine"></input><br>
            <input type="text" name ="2" placeholder = "Raaka aine"></input><br>
            <input type="text" name ="3" placeholder = "Raaka aine"></input>
            <br><br>
            <textarea name="ohje" id="6"  placeholder = "Ohje"></textarea>
            <br>
            <br>
            <input type ="submit"name ="hae"value ="Lisää resepti"></input>
        </form>
    </div>
    <?php
    if (isset($_POST['hae'])) {
        if (empty($_POST['nimi']) || empty($_POST['juoma']) || empty($_POST["ohje"])) {
            // Katsotaanko onko nimi ja juoma kentät tyhjiä.
            echo "<p> nämä kentät ovat tyhjiä </p>";
        } elseif (empty($_POST['1']) && empty($_POST['2']) && empty($_POST['3'])) {
            // Täytyy täyttää 1 kenttä vähintään raaka-ainesta
            echo "<p> täytä 1 kenttä vähintää määrästä. </p>";
        } else {
            $nimi = $_POST['nimi'];
            $juomalaji = $_POST['juoma'];
            $ohje = $_POST['ohje'];
            $hakusql = "SELECT * FROM drinkki WHERE nimi = '$nimi'";
            $tuloksia = $yhteys->query($hakusql);
            if ($tuloksia->num_rows > 0) {
                // Drinkin nimi on jo tietokannassa.
                echo "<p> Nimi löytyy jo tietokannasta </p>";
            } else {
                // Lisätään driinkki tietokantaan nimi,juomalaji,ohje ja hyväksy.
                $lisays = "INSERT INTO drinkki (Nimi,Juomalaji,Valmistusohje,Hyväksy)
                VALUES ('$nimi','$juomalaji','$ohje',0)";
                if ($yhteys->query($lisays) === TRUE) {
                    $last_id = $yhteys->insert_id;
                    $maara1 = $_POST['1'];
                    $maara2 = $_POST['2'];
                    $maara3 = $_POST['3'];
                    $aine1 = $_POST['aine1'];
                    $aine2 = $_POST['aine2'];
                    $aine3 = $_POST['aine3'];
                        // Katsotaan, että saadaan resepti lisättyä, kun ainesosat on haettu tietokannasta ja valittu niitä tietty määrä eli saadaan ehdotettua drinkki , joka menee sitten adminin hyväksymis sivulle.
                    if (!empty($maara1)&&!empty($maara2)&&!empty($maara3)) {
                        $yhteys->query("INSERT INTO drinkkiaine (ReseptiId, AineID, Määrä) VALUES ('$last_id', '$aine1', '$maara1')");
                        $yhteys->query("INSERT INTO drinkkiaine (ReseptiId, AineID, Määrä) VALUES ('$last_id', '$aine2', '$maara2')");
                        $yhteys->query("INSERT INTO drinkkiaine (ReseptiId, AineID, Määrä) VALUES ('$last_id', '$aine3', '$maara3')");
                    }
                    elseif (!empty($maara1)&&!empty($maara2)) {
                        $yhteys->query("INSERT INTO drinkkiaine (ReseptiId, AineID, Määrä) VALUES ('$last_id', '$aine1', '$maara1')");
                        $yhteys->query("INSERT INTO drinkkiaine (ReseptiId, AineID, Määrä) VALUES ('$last_id', '$aine2', '$maara2')");
                    } 
                    elseif (!empty($maara1)) {
                        $yhteys->query("INSERT INTO drinkkiaine (ReseptiId, AineID, Määrä) VALUES ('$last_id', '$aine1', '$maara1')");
                    }
                    elseif (!empty($maara2)) {
                        $yhteys->query("INSERT INTO drinkkiaine (ReseptiId, AineID, Määrä) VALUES ('$last_id', '$aine2', '$maara2')");
                    }
                    elseif (!empty($maara3)) {
                        $yhteys->query("INSERT INTO drinkkiaine (ReseptiId, AineID, Määrä) VALUES ('$last_id', '$aine3', '$maara3')");
                    }
                    elseif (!empty($maara3)&&!empty($maara2)) {
                        $yhteys->query("INSERT INTO drinkkiaine (ReseptiId, AineID, Määrä) VALUES ('$last_id', '$aine3', '$maara3')");
                        $yhteys->query("INSERT INTO drinkkiaine (ReseptiId, AineID, Määrä) VALUES ('$last_id', '$aine2', '$maara2')");
                    } 
                    elseif (!empty($maara3)&&!empty($maara1)) {
                        $yhteys->query("INSERT INTO drinkkiaine (ReseptiId, AineID, Määrä) VALUES ('$last_id', '$aine3', '$maara3')");
                        $yhteys->query("INSERT INTO drinkkiaine (ReseptiId, AineID, Määrä) VALUES ('$last_id', '$aine1', '$maara1')");
                    } 
                    echo "<p>Lisätty<p>";
                } else {
                    echo "Virhe: " . mysqli_error($yhteys);
                }
            }
        }
    }
    ?>
</body>
</html>

                    