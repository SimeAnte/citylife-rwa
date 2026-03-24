<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";

    if (mysqli_query($conn, $sql)) {
        echo "Uspješna registracija!";
    } else {
        echo "Greška!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registracija</title>
</head>
<body>

<h2>Registracija</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Registriraj se</button>
</form>

</body>
</html>