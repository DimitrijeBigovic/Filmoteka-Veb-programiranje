<?php
session_start();
require 'connection.php';
global $conn;
if (!isset($_SESSION['korisnik_id'])) {
    header("Location: index.php");
    exit();
}
if (!isset($_GET['id'])) {
    header("Location: admin-panel.php");
    exit();
}
$film_id = $_GET['id'];

$sql_Slika = "SELECT f.slika_id, s.putanja from film f LEFT JOIN slika s ON s.id = f.slika_id where f.id= $film_id";
$result_SLika = $conn->query($sql_Slika);
$row = $result_SLika->fetch_assoc();
$slika_id = $row['slika_id'];
$putanja = $row['putanja'];

$sql_Film = "DELETE FROM film WHERE id=$film_id";
$result = $conn->query($sql_Film);


if ($result) {
    $sql_SlikaDelete = "DELETE FROM slika WHERE id=" . $slika_id;
    $result_SlikaDelete = $conn->query($sql_SlikaDelete);
    if (!empty($putanja)) {
        $Stara_slika = __DIR__ . "/" . $putanja;
        if (file_exists($Stara_slika)) {
            unlink($Stara_slika);
        }
    }

    echo "<script>alert('Film Uspjesno obirsan');
window.location.href='admin-panel.php'; </script>";

    exit();
} else {

    echo "<script>alert('Film nije obrisan'); 
window.location.href='admin-panel.php';</script>";

    exit();
}
