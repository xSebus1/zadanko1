<?php

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['8-wyslij'])) {

        include_once 'zadanie_2.php';

        $id_ucznia = $_POST["8-id-ucznia"];

        $sql = "DELETE FROM uczniowie where id = '$id_ucznia'";
        $result = mysqli_query($conn, $sql);

        echo "Usunięto ucznia o id: ". $id_ucznia;

    }

    $href = "./main.php";
    echo "<a href='$href'>Powrót do strony głownej</a>";

?>