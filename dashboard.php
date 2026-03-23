<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>

<?php
if(isset($_COOKIE['user'])){
    echo "<p>Cookie User: ".$_COOKIE['user']."</p>";
}
?>

<a href="logout.php">Logout</a>

</div>

</body>
</html>