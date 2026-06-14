<?php
session_start();
require "connection.php";
global $conn;
if (!isset($_SESSION['korisnik_id'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: profil.php');
    exit();
}
$recenzija_id = $_GET['id'];
$sql_getRecenzija = "
SELECT r.id as Recenzija_id, r.ocjena, r.komentar, r.film_id, f.naziv as ime_filma
FROM recenzija r 
JOIN film f ON f.id = r.film_id
WHERE r.id=$recenzija_id";
$result_getRecenzija = $conn->query($sql_getRecenzija);
if ($result_getRecenzija) {
    $row_getRecenzija = $result_getRecenzija->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    extract($_POST);
    $recenzija_id = $_GET['id'];
    $sql_UPDATE = "UPDATE recenzija SET ocjena=$ocjena, komentar='$sadrzajRecenzije' WHERE id=$recenzija_id ";
    $result_UPDATE = $conn->query($sql_UPDATE);
    if (!$result_UPDATE) {
        echo "<scrpit>alert('Doslo je do greske tokom izmjene recenzije'); </scrpit>";
        exit();
    }
    header('Location: profil.php');
    exit();


}


include("edit-recenzija.html");