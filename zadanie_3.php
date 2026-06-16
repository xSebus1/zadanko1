<?php
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['3-wyslij'])) {

        $imie = $_POST["3-imie"];
        $data = $_POST["3-data"];
        $kolor = $_POST["3-kolor"];
        $zadowolenie = $_POST["3-zadowolenie"];
        $opinia = $_POST["3-opinia"];

        echo $imie. " ". $data. " <br>". $kolor. " ". $zadowolenie. " <br>". $opinia;
    
    }

    $href = "./main.php";
    echo "<a href='$href'>Powrót do strony głownej</a>";

?>