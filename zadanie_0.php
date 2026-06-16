<?php
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['0-wyslij'])) {

        $imie = $_POST["0-imie"];
        $email = $_POST["0-email"];
        $temat = $_POST["0-temat"];
        $wiadomosc = $_POST["0-wiadomosc"];

        echo $wiadomosc. " ". $email. " ". $temat. " ". $wiadomosc;
    
    }

    $href = "./main.php";
    echo "<a href='$href'>Powrót do strony głownej</a>";

?>