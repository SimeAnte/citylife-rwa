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
    $event_date = $_POST["event_date"];
    $description = $_POST["description"];

    $sql = "INSERT INTO events (city_id, name, event_date, description)
            VALUES ('$city_id', '$name', '$event_date', '$description')";

    if (mysqli_query($conn, $sql)) {
        echo "Događaj dodan!";
    } else {
        echo "Greška: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dodaj događaj</title>
</head>
<body>

<h2>Dodaj događaj</h2>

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
    <input type="text" name="name" placeholder="Naziv događaja" required><br><br>
    <input type="date" name="event_date" required><br><br>
    <textarea name="description" placeholder="Opis događaja" required></textarea><br><br>
    <button type="submit">Dodaj događaj</button>
</form>

</body>
</html>