<?php

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['9-wyslij'])) {

        include_once 'zadanie_2.php';

        $id_ucznia = $_POST["9-id-ucznia"];
        $new_email = $_POST["9-new-email"];

        $sql = "UPDATE uczniowie set email = '$new_email' where id = '$id_ucznia'";
        $result = mysqli_query($conn, $sql);

        echo "Zaaktualizowano email ucznia o id: ". $id_ucznia. " --> ". $new_email;

    }

    $href = "./main.php";
    echo "<a href='$href'>Powrót do strony głownej</a>";

?>