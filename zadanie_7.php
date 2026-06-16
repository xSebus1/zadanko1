<?php

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['7-wyslij'])) {

        include_once 'zadanie_2.php';

        $id_ucznia = $_POST["7-id-ucznia"];

        $sql = "SELECT * FROM uczniowie where id = '$id_ucznia'";
        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result)) {
            echo "ID: <br>". $row["id"]. " Imie: <br>". $row["imie"]. " Email <br>". $row["email"]. " Wiek <br>". $row["wiek"]. " Id_Klasy <br>". $row["id_klasy"];
        }

    }

    $href = "./main.php";
    echo "<a href='$href'>Powrót do strony głownej</a>";

?>