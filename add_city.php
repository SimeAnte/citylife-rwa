<?php
include("db.php");
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];

    $sql = "INSERT INTO cities (name) VALUES ('$name')";

    if (mysqli_query($conn, $sql)) {
        echo "Grad dodan!";
    } else {
        echo "Greška!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dodaj grad</title>
</head>
<body>

<h2>Dodaj grad</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Naziv grada" required><br><br>
    <button type="submit">Dodaj</button>
</form>

</body>
</html>