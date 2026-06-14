<?php
session_start();
require 'connection.php';

global $conn;

if (!isset($_SESSION['korisnik_id']) || $_SESSION['tip_id'] != 1) {
    header("location:index.php");
    exit();

}

$sql = "SELECT f.id, f.naziv,f.godina from film f";
$result = $conn->query($sql);

if (!$result) {
    die("Greska kod filmova: " . $conn->error);
}

$sql_zanrovi = "SELECT * FROM zanr";
$result_zanrovi = $conn->query($sql_zanrovi);
if (!$result_zanrovi) {
    die("Greska kod zanrova: " . $conn->error);
}
include('admin-panel.html');
