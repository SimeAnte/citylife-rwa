<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin</title>
</head>
<body>

<h1>Admin stranica</h1>
<p>Dobrodošao, <?php echo $_SESSION["user"]; ?>!</p>

<a href="logout.php">Logout</a>

</body>
</html>