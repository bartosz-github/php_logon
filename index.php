<?php 
session_start();
if(!isset($_SESSION["user"])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>User Dasboard</title>
</head>
<body>
        <div class="container">
            <h1>Welcome do Dashboard</h1>
            <a href="logout.php" class="btn btn-warning">Logout</a>
        </div>
    <a href="login.php">Login</a>
    <br>
    <a href="registration.php">Registration</a>
</body>
</html>