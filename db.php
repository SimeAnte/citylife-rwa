<?php

$host = "127.0.0.1";
$port = "3307";
$user = "root";
$password = "";
$database = "citylife";

$conn = mysqli_connect($host, $user, $password, $database, $port);

if (!$conn) {
    die("Greška u spajanju: " . mysqli_connect_error());
}

?>