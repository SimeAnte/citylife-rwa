<?php
include("db.php");

$id = $_GET["id"];

$sql = "SELECT * FROM cities WHERE id=$id";
$result = mysqli_query($conn, $sql);
$city = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title><?php echo $city["NAME"]; ?></title>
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

<div class="container">
    <h1><?php echo $city["NAME"]; ?></h1>

    <h2>Sadržaji u gradu</h2>

    <?php
    $sql_places = "SELECT * FROM places WHERE city_id=$id";
    $result_places = mysqli_query($conn, $sql_places);

    while ($place = mysqli_fetch_assoc($result_places)) {
        echo "<div class='card'>";
        echo "<a href='delete_place.php?id=" . $place["id"] . "' style='color:red;'>Obriši</a>";
        echo "<h3>" . $place["name"] . "</h3>";
        echo "<p><strong>Tip:</strong> " . $place["type"] . "</p>";
        echo "<p>" . $place["description"] . "</p>";
        echo "</div>";
    }
    ?>

    <h2>Događaji u gradu</h2>

    <?php
    $sql_events = "SELECT * FROM events WHERE city_id=$id";
    $result_events = mysqli_query($conn, $sql_events);

    while ($event = mysqli_fetch_assoc($result_events)) {
        echo "<div class='card'>";
        echo "<h3>" . $event["name"] . "</h3>";
        echo "<p><strong>Datum:</strong> " . $event["event_date"] . "</p>";
        echo "<p>" . $event["description"] . "</p>";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>