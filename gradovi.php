<?php
include("db.php");
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Gradovi</title>
    <link rel="stylesheet" href="css/stil.css">
</head>
<body>

<nav>
    <a href="index.php">Početna</a>
    <a href="gradovi.php">Gradovi</a>
    <a href="#">Sadržaji</a>
    <a href="#">Događaji</a>
    <a href="#">Kontakt</a>
    <a href="admin.php">Admin</a>
</nav>

<h1>Gradovi</h1>

<?php
$sql = "SELECT * FROM cities";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Greška u upitu: " . mysqli_error($conn));
}

while ($row = mysqli_fetch_assoc($result)) {
    echo "<p><a href='grad.php?id=" . $row["id"] . "'>" . $row["NAME"] . "</a></p>";
}
?>

</body>
</html>