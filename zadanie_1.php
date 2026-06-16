<?php
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['2-wyslij'])) {

        $imie_nazwisko = $_POST["2-imie"];
        $login = $_POST["2-login"];
        $haslo = $_POST["2-haslo"];
        $wiek = $_POST["2-wiek"];
        $kraj = $_POST["2-kraj"];

        echo $imie_nazwisko. " ". $login. " ". $haslo. " ". $wiek. " ". $kraj;
    
    }

    $href = "./main.php";
    echo "<a href='$href'>Powrót do strony głownej</a>";

?>