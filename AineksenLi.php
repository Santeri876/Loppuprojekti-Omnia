<?php session_start();
 include_once 'yhteys.php'?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <link rel="stylesheet" href="muntyyli.css">
    <meta charset="UTF-8">
    <title>Aineksen lisäys</title>
    
</head>
<body>
    <div class = "sailio">
        <div class="ylavalikko">
            <?php 
            //Haetaan  ylävalikko ja loginit tällä.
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

        
        <div class = "otsikko">
            <h1>Lisää aines</h1>
        </div>
        <div class = "lisaa">
            <form action = "AineksenLi.php" method="post" >
                <label for = "aines"></label>
                <input type = "text" name="aines" placeholder="Aineksen nimi"><br><br>
                <input type = "submit" name="lisays" value="Lisää aines">
            </form>
        </div>
            <?php
            //Tässä tarkastetaan, että aines nimen kenttä ei saa oll tyhjä.
        if(isset($_POST["lisays"])){    
            if(empty($_POST["aines"])){
                echo"<p>Tekstikenttä ei saa olla tyhjä</p>";
            }
            else {
                // Tässä katsotaan, että ainesosaa ei ole jo käytössä samalla ninemellä.
                $aines = mysqli_real_escape_string($yhteys, $_POST['aines']);
                $hakusql = "SELECT * FROM ainesosa WHERE nimi = '$aines'";
                $tulokset = $yhteys->query($hakusql);
                if($tulokset -> num_rows > 0){
                    echo"<p>Ainesosa on jo käytössä</p>";
                }
                else{
                    // Lisätään ainesosa tietokantaan.
                    $lisays = "INSERT INTO ainesosa (nimi) VALUES ('$aines')";
                    if (  $yhteys->query($lisays) === TRUE) {
                        echo "<p>Ainesosa lisätty!</p>";
                    }
                    else {
                        echo "Virhe: " . mysqli_error($yhteys);
                    }
                    }
            }
        ?>
        <div class = "lisatyt">
            <?php
            echo" <h2>Lisätyt ainekset: <h2>";
            // Tuodaan näkyviin lisätyt ainesosat tietokannasta sivulle.
            $TietokantaAinesosat = "SELECT nimi FROM ainesosa order by nimi";
            $nimi = $_POST['aines'];
            $tulos = $yhteys -> query($TietokantaAinesosat);
            if($tulos -> num_rows > 0){
                while($rivit = $tulos -> fetch_assoc()){
                    echo"<li>ainesosa:". $rivit["nimi"]. "</li>";
                }
            }
            else{
                echo"<p>Tietokannasta ei ole mitään</p>";
            }
        }
        ?>
        </div>
    </div>
</body>
</html>
