<?php  session_start(); 
    include('yhteys.php');
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <title>Drinkin poisto</title>
    <link rel = "stylesheet" href = "muntyyli.css">
</head>

<body>
    <div class = "poista">
        <div class = "ylavalikko10">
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
        <div id = "otsikko22">
            <h2>Poista drinkki</h2>
        </div>
    <?php
        //Hakee tarvittavat tiedot tietokannasta
        $tulos = $yhteys-> query("SELECT ReseptiID, Nimi From drinkki");
        ?>
        <?php
        while($rivi = $tulos->fetch_assoc()){
            ?>
            
            <form method="POST">
                <?php
            echo "Drinkki: " . $rivi['Nimi'] . " <button type='submit' name='poisto' value ='{$rivi['ReseptiID']}'" . $rivi['ReseptiID'] . "'>poista</button><br>";
            
                ?>
            </form>
            <?php
        
            ?>
            <?php
        }
        ?>
    <?php 
    ?>
    <?php 
    //Poistaa drinkin tietokannasta.
        if(isset($_POST["poisto"])){
            $poistoID = $_POST["poisto"];
            $yhteys->query("DELETE FROM drinkki WHERE ReseptiID = $poistoID");
            echo"Poistettu";

        }
    
    ?>
    </div>
</body>
</html>
