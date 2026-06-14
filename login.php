<?php
session_start();
require "connection.php";


global $conn;

if (isset($_SESSION['korisnik_id'])) {
    header("Location:index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    extract($_POST);


    $sql = "SELECT * FROM korisnik WHERE email='$korisnik_ili_email'";
    $result = $conn->query($sql);


    if ($result->num_rows > 0) {
        $korisnik = $result->fetch_assoc();
        if ($lozinka == $korisnik['lozinka']) {
            $_SESSION['korisnik_id'] = $korisnik['id'];
            $_SESSION['korisnicko_ime'] = $korisnik['korisnicko_ime'];
            $_SESSION['korisnicko_email'] = $korisnik['email'];
            $_SESSION['tip_id'] = $korisnik['tip_id'];
            header("Location:profil.php");
        } else {
            echo "<script>alert('Pogresna lozinka');</script>";
        }
    } else {
        echo "<script>alert('Korisnik ne postoji');</script>";
    }


}
include("login.html");
