<?php
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['4-wyslij'])) {

        $poziom = $_POST["4-poziom"];
        $zainteresowania = $_POST["4-zainteresowania"];
        $miasto = $_POST["4-miasto"];
        $uwagi = $_POST["4-uwagi"];

        $for_zain = serialize($zainteresowania);

        echo $poziom. " ". $miasto. " ". $uwagi. " ". $for_zain;

    }

    $href = "./main.php";
    echo "<a href='$href'>Powrót do strony głownej</a>";

?>