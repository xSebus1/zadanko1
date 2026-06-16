<?php

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['6-wyslij'])) {

        include_once 'zadanie_2.php';

        $imie = $_POST["6-imie"];
        $nazwisko = $_POST["6-nazwisko"];
        $email = $_POST["6-email"];
        $wiek = $_POST["6-wiek"];
        $id_klasy = $_POST["6-id_klasy"];

        $sql = "INSERT INTO uczniowie (imie, nazwisko, email, wiek, id_klasy) VALUES ('$imie', '$nazwisko', '$email', '$wiek', '$id_klasy')";
        $result = mysqli_query($conn, $sql);

    }

    $href = "./main.php";
    echo "<a href='$href'>Powrót do strony głownej</a>";

?>