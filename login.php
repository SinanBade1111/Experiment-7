<?php
session_start();

$loggedIn = false;

// Check cookie (if already logged in before)
if(isset($_COOKIE['user'])){
    $loggedIn = true;
}

// Login logic
if(isset($_POST['login']) && !$loggedIn){

    $username = $_POST['username'];
    $password = $_POST['password'];

    // simple fixed login
    if($username == "admin" && $password == "1234"){

        // set cookie
        setcookie("user", $username, time()+3600);

        // set session
        $_SESSION['user'] = $username;

        header("Location: dashboard.php");
        exit();
    }
    else{
        $error = "Invalid Login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>User Login</h2>

<?php if($loggedIn){ ?>

<p style="color:#00adb5;">Already Logged In</p>
<a href="dashboard.php">Go to Dashboard</a>

<?php } else { ?>

<?php if(isset($error)){ ?>
<p style="color:red;"><?php echo $error; ?></p>
<?php } ?>

<form method="post">

<input type="text" name="username" placeholder="Enter Username" required>

<input type="password" name="password" placeholder="Enter Password" required>

<button type="submit" name="login">Login</button>

</form>

<?php } ?>

</div>

</body>
</html>