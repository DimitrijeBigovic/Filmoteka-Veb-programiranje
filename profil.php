<?php

session_start();
require "connection.php";
global $conn;
if (!isset($_SESSION['korisnik_id'])) {
    header('Location: login.php');
    exit();
}
$korisnik_id = $_SESSION['korisnik_id'];
$sql = "SELECT * FROM korisnik WHERE id ='$korisnik_id'";
$result = $conn->query($sql);
$korisnik = $result->fetch_assoc();

$sql_recenzije = "SELECT r.id as id_recenzije , f.id, r.ocjena, r.komentar, f.naziv 
FROM filmoteka.recenzija r JOIN film f ON f.id=r.film_id 
WHERE r.korisnik_id=$korisnik_id
ORDER BY f.naziv DESC";
$result_recenzije = $conn->query($sql_recenzije);


include("profil.html");