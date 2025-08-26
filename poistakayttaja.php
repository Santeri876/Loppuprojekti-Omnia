
<?php 
    include('yhteys.php');
    session_start(); 
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <title>poistakayttaja</title>
    <link rel="stylesheet" href="muntyyli.css">
</head>

<body>
    <div class = "kayttajanP ">
        <div class = ylavalikko15>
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
        <div id = "otsikko77">
            <h2> Poista kayttaja </h2>
        </div>
        <?php

        //Haetaan tiedot tietokannasta, että voidaa poistaa käyttäjä.
        $tulos = $yhteys->query("SELECT käyttäjätunnus FROM kayttaja");

        while ($rivi = $tulos->fetch_assoc()) {
            $tunnus = $rivi['käyttäjätunnus'];
            echo "<form method='POST'>";
            echo "Käyttäjä $tunnus <button type='submit' name='poistetaan' value='$tunnus'>poista</button><br>";
            echo "</form>";
        }
        // Poistetaan käyttäjä tietokannasta.
        if (isset($_POST["poistetaan"])) {
            $poistamisID = $_POST["poistetaan"];
            $yhteys -> query("DELETE FROM kayttaja WHERE käyttäjätunnus = '$poistamisID'");
        }
        ?>
    </div>
</body>
</html>
