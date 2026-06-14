<?php
session_start();
require("connection.php");
global $conn;

$film_id = $_GET['id'];


$sql = "SELECT f.id as film_id, f.naziv, f.godina, f.sadrzaj,s.putanja from film f LEFT JOIN slika s ON s.id=f.slika_id WHERE f.id=$film_id";
$result_film = $conn->query($sql);
if ($result_film) {
    $row = $result_film->fetch_assoc();
}
$sql_Zanrovi = "SELECT z.naziv as ZanrNaziv from zanr z JOIN film_zanr fz ON fz.zanr_id=z.id  WHERE fz.film_id=$film_id";
$result_Zanrovi = $conn->query($sql_Zanrovi);

$sql_glumci = "SELECT * from glumac g
JOIN film_glumac fg ON fg.glumac_id= g.id
WHERE fg.film_id=$film_id";
$result_glumci = $conn->query($sql_glumci);
if (!$result_glumci) {
    echo "<script>alert('Doslo je do greske kod glumaca')</script>";

}

$sql_recenzije = "SELECT r.id , r.ocjena, r.komentar, DATEDIFF(NOW(), r.datum) as razlika_dana , k.korisnicko_ime from recenzija r JOIN korisnik k on k.id=r.korisnik_id where r.film_id=$film_id ";
$result_recenzije = $conn->query($sql_recenzije);
if (!$result_recenzije) {
    echo "<script>alert('Doslo je do greske kod recenzija')</script>";

}

$sql_avgOcjene = "SELECT ROUND(AVG(ocjena),2) as ocjenaAVG from recenzija where film_id=$film_id";
$result_avgOcjene = $conn->query($sql_avgOcjene);
if ($result_avgOcjene) {
    $row_ocjena = $result_avgOcjene->fetch_assoc();
}


include("film-detalji.html");
