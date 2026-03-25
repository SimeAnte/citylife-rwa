<?php
session_start();
include("db.php");

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $city_id = $_POST["city_id"];
    $name = $_POST["name"];
    $type = $_POST["type"];
    $description = $_POST["description"];

    $sql = "INSERT INTO places (city_id, name, type, description) 
            VALUES ('$city_id', '$name', '$type', '$description')";

    if (mysqli_query($conn, $sql)) {
        echo "Sadržaj dodan!";
    } else {
        echo "Greška: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dodaj sadržaj</title>
</head>
<body>

<h2>Dodaj sadržaj</h2>

<form method="POST">
    <select name="city_id" required>
    <option value="">-- Odaberi grad --</option>
    <?php
    $cities = mysqli_query($conn, "SELECT * FROM cities");
    while ($c = mysqli_fetch_assoc($cities)) {
        echo "<option value='" . $c["id"] . "'>" . $c["NAME"] . "</option>";
    }
    ?>
</select>
    <input type="text" name="name" placeholder="Naziv mjesta" required><br><br>
    <input type="text" name="type" placeholder="Tip (kafić, restoran, klub...)" required><br><br>
    <textarea name="description" placeholder="Opis" required></textarea><br><br>
    <button type="submit">Dodaj</button>
</form>

</body>
</html>