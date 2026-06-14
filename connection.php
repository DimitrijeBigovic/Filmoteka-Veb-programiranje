<?php

$conn = new mysqli("localhost", "root", "Dimitrije78", "filmoteka", 3306);

if ($conn->connect_error) {
    exit("Connection failed: " . $conn->connect_error);
}