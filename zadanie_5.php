<?php
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['5-wyslij'])) {

        $telefon = $_POST["5-tel"];
        $url = $_POST["5-url"];
        $plik = $_FILES["5-plik"];

        $for_plik = serialize($plik);

        echo $telefon. " <br>". $url. " <br>". $for_plik;

    }

    $href = "./main.php";
    echo "<a href='$href'>Powrót do strony głownej</a>";

?>