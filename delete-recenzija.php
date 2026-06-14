<?php
session_start();
require "connection.php";
global $conn;

if (!isset($_SESSION['korisnik_id']) && !isset($_GET['id'])) {
    header('Location: index.php');
    exit();

}

$korisnik_id = $_SESSION['korisnik_id'];
$recenzija_id = $_GET['id'];
$SQL = "DELETE FROM recenzija WHERE id=$recenzija_id";
$result = $conn->query($SQL);
if (!$result) {
    header('Location: index.php');
    exit();
}
header('Location: profil.php?id='.$korisnik_id);
exit();


