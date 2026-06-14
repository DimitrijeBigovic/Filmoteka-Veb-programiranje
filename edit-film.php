<?php
session_start();
require 'connection.php';
global $conn;
if (!isset($_SESSION['korisnik_id']) || $_SESSION['tip_id'] != "1") {
    header("Location: index.php");
    exit();
}
if (!isset($_GET['id'])) {
    header("Location: admin-panel.php");
    exit();
}
$film_id = $_GET['id'];
$SQL = "SELECT f.id as id_film, f.naziv, f.godina, f.sadrzaj,f.slika_id , s.putanja from film f left join slika s ON f.slika_id=s.id where f.id=$film_id";
$result_FILM = mysqli_query($conn, $SQL);
if ($result_FILM->num_rows == 0) {
    echo "Film ne postjoi";
    exit();
}
$film = $result_FILM->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    extract($_POST);
    $sql_upadte_film = "UPDATE film SET naziv=?, godina=?, sadrzaj=? where id=?";
    $sql_update_prepare = $conn->prepare($sql_update_film);
    $sql_update_prepare->bind_param("sisi", $naziv, $godina, $sadrzaj, $film_id);
    $result_upadte_film = $sql_update_prepare->execute();
    if (!$result_upadte_film) {
        echo "<script>alert('Film nije izmjenjen');</script>";
    }
    if (isset($_FILES['photo']['name']) && $_FILES['photo']['error'] == 0 && !empty($_FILES['photo']['name'])) {

        $ime_Slike = $_FILES['photo']['name'];
        $lokacijaSlike = $_FILES['photo']['tmp_name'];
        $ekstenzija = pathinfo($ime_Slike, PATHINFO_EXTENSION);
        $novoImeSlike = strtolower($naziv);
        $novoImeSlike = str_replace(" ", "-", $novoImeSlike);
        $putanja = "slike/" . $novoImeSlike . "." . $ekstenzija;
        $putanjaUpload = __DIR__ . "edit-film.php/" . $putanja;
        if (move_uploaded_file($lokacijaSlike, $putanjaUpload)) {

            if (!empty($film['putanja'])) {
                $Stara_slika = __DIR__ . "edit-film.php/" . $film['putanja'];
                if (file_exists($Stara_slika)) {
                    unlink($Stara_slika);
                }
            }
            if (!empty($film['slika_id'])) {
                $slika_id = $film['slika_id'];

                $sql_upadte_slike = "UPDATE slika SET putanja=? where id=?";
                $sql_update_slike_prepared = $conn->prepare($sql_upadte_slike);
                $sql_update_slike_prepared->bind_param("si", $putanja, $slika_id);
                $result_upadte_slike = $sql_update_slike_prepared->execute();
                if (!$result_upadte_slike) {
                    echo "<script>alert('Greška pri izmjeni slike u bazi: " . $conn->error . "');</script>";
                    exit();
                }
            } else {
                $sql_insert_slike = "INSERT INTO slika (putanja) VALUES (?)";
                $sql_insert_slike_prepared = $conn->prepare($sql_insert_slike_prepared);
                $sql_update_slike_prepared->bind_param("s", $putanja);
                $result_insert_slike = $sql_update_slike_prepared->execute();
                if ($result_insert_slike) {
                    $nova_slika_id = $conn->insert_id;
                    $sql_povezi_sliku = "UPDATE film SET slika_id='$nova_slika_id' where id=$film_id";
                    $result_povezi_sliku = $conn->query($sql_povezi_sliku);
                } else {
                    echo "<script> alert('Greška pri dodavanju nove slike: " . $conn->error . "')  ; </script>";
                    exit();
                }
            }

        } else {
            echo "<script>alert('Nova slika nije uploadovana');</script>";
        }


    } else {
        header("Location: admin-panel.php");
        exit();
    }

}

include('edit-film.html');