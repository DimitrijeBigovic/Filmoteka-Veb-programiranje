<?php
session_start();
require "connection.php";
global $conn;
if (!isset($_SESSION['korisnik_id'])) {
    header("Location: index.php");
    exit();
}
$korisnik_id_session = $_SESSION['korisnik_id'];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_FILES['json_file']) || $_FILES['json_file']['error'] != 0) {
        echo "<script >alert('Doslo je do greske tokom dobijanja fajla');</script>";
        exit();
    }
    $tmp_putanja = $_FILES['json_file']['tmp_name'];
    $json_sadrzaj = file_get_contents($tmp_putanja);
    $recenije = json_decode($json_sadrzaj, true);
    if ($recenije == null) {
        echo "<script >alert('Import je prazan');</script>";
        exit();
    }
    foreach ($recenije as $rec) {
        $korisnik_id =$korisnik_id_session;
        $film_id = $rec['film_id'];
        $ocjena = $rec['ocjena'];
        $komentar = $rec['komentar'];
        $datum = $rec['datum'];
        $sql = "INSERT INTO recenzija (korisnik_id, film_id, ocjena, komentar, datum) 
VALUES ($korisnik_id,$film_id,$ocjena,'$komentar','$datum')";
        $result = $conn->query($sql);

    }
    echo "<script >alert('Recenzija je uspesno dodana');
window.location.href='profil.php';</script>";
    exit();

}

