<?php
session_start();
require("connection.php");
global $conn;

if (isset($_SESSION['korisnik_id'])) {
    header("location:index.php");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    extract($_POST);
    if (!empty($regUser)) {
        if (filter_var($regEmail, FILTER_VALIDATE_EMAIL)) {

            $sql_check = "SELECT id FROM korisnik WHERE email=?";
            $sql_check_stmt = $conn->prepare($sql_check);
            $sql_check_stmt->bind_param("s", $regEmail);
            $sql_check_stmt->execute();
            $result = $sql_check_stmt->get_result();
            if ($result->num_rows > 0) {
                echo "<script>alert('Korisnik sa ovim email-om vec postoji!!!')</script>";
            } else {
                $sql = "INSERT INTO korisnik(korisnicko_ime, email, lozinka, tip_id) values (?, ?, ?, '2')";
                $sql_statment = $conn->prepare($sql);
                $sql_statment->bind_param("ssi", $regUser, $regEmail, $regPass);
                $result = $sql_statment->execute();
                if ($result) {
                    header("location:login.php");
                    exit();
                } else {
                    echo "<script>alert('Doslo je do greske tokom registracije');</script>";
                }
            }


        } else {
            echo "<script>alert('Email nije validan');</script>";
        }
    } else {
        echo "<script>alert('Korisnicko ime nije u redu!!');</script>";
    }

}
include("register.html");

