
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <title>Rekisteröinti sivu</title>
    <link rel="stylesheet" href="muntyyli.css">
</head>
<body>
    <div class="ylävalikko1">
        
        <?php 
        // luodaan sessio sekä navigaatio valikko haetaan.
            session_start(); 
            $_SESSION["i"] = "2";
            include('yhteys.php');
            include_once("naviGuest.php");
        ?>
    </div>

    <div class="rekisterirointi">
        <div class = "otsikko1">
            <h2>rekisteröidy</h2>
        </div>
        <div class="rekisteri">
            <form action="rekisteriröinti.php" method = "post">
                <input type = "text" name = "käyttäjä" placeholder = "Käyttäjätunnus"><br><br>
                <input type = "password" name = "salasana" placeholder = "Salasana"><br><br>
                <input type = "email" name = "sähköposti" placeholder = "Sähköposti"><br><br>
                <input type = "checkbox" id = "tietue" name = "tietosuoja" value = "tietosuoja">
                <label for = "rekisteri">Vahvistamalla hyväksyt tietosuojamme</label><br><br>
                <a href = "http://localhost/loppuprojekti/tietosuoja.php">Täältä pääset tietosuojaan</a><br><br>
                <input type = "submit" name = "rekisteröidy" value = "rekisteröidy">
            </form>
        </div>
    


        <?php

        if (isset($_POST["rekisteröidy"])) {
            //Tässä katsotaan, että kentät eivät ole tyhjiä eli niihin pitää kirjottaa jotain.
            if (empty($_POST["käyttäjä"]) || empty($_POST["sähköposti"]) || empty($_POST["salasana"])) {
                echo "<p>Kentät ovat tyhjiä</p>";
            } elseif (!isset($_POST["tietosuoja"])) {
                // Tässä sinun täytyy painaa checkboxia varmitaaksesi, että ole lukenut tietosuojan
                echo "<p>Sinun on luettava tietosuoja</p>";
            } else {
                $kayttis = $_POST["käyttäjä"];
                $salis = $_POST["salasana"];
                $sposti = $_POST["sähköposti"];

                // Tässä tarkastetaan, että löytyykö samannimistä käyttäjätunnusta tietokannasta.
                $hakusql = "SELECT * FROM kayttaja WHERE käyttäjätunnus = '$kayttis'";
                $tuloksia = $yhteys->query($hakusql);
                if ($tuloksia -> num_rows > 0) {
                    echo "<p>Käyttäjätunnus löytyy jo tietokannasta</p>";
                } else {
                    // Tässä lisätään käyttäjän tiedot tietokantaan
                        $lisays = "INSERT INTO kayttaja (käyttäjätunnus, salasana, sähköposti, rooli, tietosuoja)
                        VALUES ('$kayttis', '$salis', '$sposti', 0, 1)";
                        if ($yhteys->query($lisays) === TRUE) {
                            echo "<p> Käyttäjä lisätty! </p>";
                        } else {
                            echo "Virhe: " . mysqli_error($yhteys);
                        }
                    }
                }
        }
        ?>
    </div>
</body>
</html>


