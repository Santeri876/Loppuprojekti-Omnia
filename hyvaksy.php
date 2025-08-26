<?php 
 session_start(); 
include('yhteys.php');
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="muntyyli.css">
    <title>Hyväksy drinkki</title>
</head>
<body>

    <?php ?>
    <div class = 'hyvaksyminen'>
        <div class = 'ylavalikko12'>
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
                        include_once 'naviGuest.php';
                    }
                    else{
                        header('login.php');
                    }
                }
                else{
                    header('login.php');
                }
            ?>
        </div>
        <h2> Hyvaksyminen   </h2>
        <?php 
        // Tässä valitaan sql tietokannasta mitä haetaan.
        $tulos = $yhteys->query("SELECT ReseptiID, Nimi, Hyväksy FROM drinkki ");
            
        if ($tulos->num_rows > 0) {
            echo "<form method='POST'>";
            while ($rivi = $tulos->fetch_assoc()) {
                echo  ($rivi['Nimi']) . 
                " <button type='submit' name='lisays' value='{$rivi['ReseptiID']}'>lisää</button>" . 
                " <button type='submit' name='poista' value='{$rivi['ReseptiID']}'>poista</button><br>";
            }
            echo "</form>";
        }
        // Tässä hyväksytään ehdotettu drinkki
        if(isset($_POST['lisays'])){
            $LisaaID = $_POST['lisays'];
            $yhteys->query("UPDATE drinkki SET Hyväksy = 1 WHERE ReseptiID = $LisaaID");
            echo"<p>Hyvaksytty</p>";
        }

        // Tässä hylätään drinkki
        if(isset($_POST["poista"])){
            $poistaID = $_POST['poista'];
            $yhteys ->query("DELETE FROM drinkki WHERE ReseptiID = $poistaID");
            echo"<p> Poistettu </p>";
        }
        ?>
    </div>
</body>
</html>

