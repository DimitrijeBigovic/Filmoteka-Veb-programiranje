<?php
session_start();
require "connection.php";
global $conn;
if (!isset($_SESSION['korisnik_id'])) {
    header('Location: index.php');
    exit();
}
$korisnik_id = $_SESSION['korisnik_id'];
$sql = "SELECT r.id, r.film_id, r.ocjena, r.komentar, r.datum FROM recenzija r JOIN korisnik k ON k.id = r.korisnik_id WHERE r.korisnik_id =$korisnik_id";
$result = $conn->query($sql);
$recenzija = array();
while ($row = $result->fetch_assoc()) {
    $recenzija[] = $row;
}
$korisnicko_ime = $_SESSION['korisnicko_ime'];
$korisnicko_ime = str_replace(" ", "-", $korisnicko_ime);
header('Content-type: application/json');
header('Content-disposition: attachment; filename=recenzija-' . $korisnicko_ime . '.json');
echo json_encode($recenzija, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
exit();