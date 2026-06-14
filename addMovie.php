<?php
session_start();
require 'connection.php';
global $conn;
if (!isset($_SESSION['korisnik_id'])) {
    header("Location: index.php");
    exit();
}

$sql_zanrovi = "SELECT * FROM zanr";
$result_zanrovi = $conn->query($sql_zanrovi);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['zanrovi'])) {
        echo "<script>alert('Najmanje jedan zanr mora biti izabran');
window.location.href='admin-panel.php'</script>";
        exit();

    }
    extract($_POST);

    $ime_slike = $_FILES['photo']['name'];
    $lokacijaSlike = $_FILES['photo']['tmp_name'];
    $ekstenzija = pathinfo($ime_slike, PATHINFO_EXTENSION);
    $novoImeSlike = strtolower($nazivFilma);
    $novoImeSlike = str_replace(" ", "-", $novoImeSlike);
    $novoImeSlike = $novoImeSlike . "." . $ekstenzija;


    $putanja = "slike/" . $novoImeSlike;

    if (move_uploaded_file($lokacijaSlike, $putanja)) {
        $sql_slika = "INSERT INTO slika(putanja) values (?)";
        $result_prepare = $conn->prepare($sql_slika);
        $result_prepare->bind_param("s", $putanja);
        $result_slika = $result_prepare->execute();

        if ($result_slika) {
            $Slika_id = $conn->insert_id;
            $Sql_film = "INSERT INTO film(naziv,godina,sadrzaj,slika_id) VALUES (?,?,?,?)";
            $result_prepare = $conn->prepare($Sql_film);
            $result_prepare->bind_param("sisi", $nazivFilma, $godinaFilma, $sadrzajFilma, $Slika_id);
            $result = $result_prepare->execute();

            if ($result) {
                $film_id = $conn->insert_id;


                $sql_film_zanr = "INSERT INTO film_zanr (film_id, zanr_id) VALUES (?,?)";

                $result_film_zanr_prepare = $conn->prepare($sql_film_zanr);
                foreach ($zanrovi as $zanr_id) {
                    $result_film_zanr_prepare->bind_param("ii", $film_id, $zanr_id);
                    $result_film_zanr = $result_film_zanr_prepare->execute();
                    if (!$result_film_zanr) {
                        echo "<script>alert('Doslo je do greske tokom unosena zanrova');
window.location.href='admin-panel.php';</script>";
                        exit();
                    }
                }

                header("Location: admin-panel.php");
                exit();

            } else {
                echo "<script>alert('Greška pri dodavanju filma');
window.location.href='admin-panel.php';</script>";
            }

        } else {
            echo "<script>alert('Greška pri dodavanju slike u bazu');
window.location.href='admin-panel.php';</script>";
        }

    } else {
        echo "<script>alert('Slika nije uploadovana');
window.location.href='admin-panel.php';</script>";

    }

}