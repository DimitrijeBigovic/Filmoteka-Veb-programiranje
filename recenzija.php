<?php
session_start();
require "connection.php";
global $conn;


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    extract($_POST);
    $film_id = $_POST['film_id'];

    if (!isset($_SESSION['korisnik_id'])) {
        echo "<script>alert('Korisnik mora biti ulogovan da bi objavio recenziju!!');
    window.location.href='login.php';
</script>";
        exit();
    }
    $korisnik_id = $_SESSION['korisnik_id'];
    $sql_recenzija = "INSERT INTO recenzija (korisnik_id,film_id, ocjena,komentar,datum)
VALUES 
   ($korisnik_id,$film_id, $ocjena,'$sadrzajRecenzije',CURDATE())";
    $result_recenzija = $conn->query($sql_recenzija);
    if (!$result_recenzija) {
        echo "<script>alert('Doslo je do greske prilikom unosenja recenzije!');</script>";
        exit();


    }
    header("Location: film-detalji.php?id=$film_id");
    exit();


}

