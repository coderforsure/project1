<?php
include 'db.php';
session_start();
$msg = "";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $res = mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($res) > 0){
        $row = mysqli_fetch_assoc($res);
        if(password_verify($password,$row['password'])){
            $_SESSION['user'] = $username;
            header("Location:index.php");
        } else {
            $msg = "Wrong password!";
        }
    } else {
        $msg = "User not found!";
    }
}
?>

<html>
<head><title>Login</title></head>
<body>
<h1>Login</h1>

<form method="post">
<input type="text" name="username" placeholder="Username" required><br><br>
<input type="password" name="password" placeholder="Password" required><br><br>
<button name="login">Login</button>
</form>

<p><?= $msg ?></p>
<p>No account? <a href="register.php">Register</a></p>
</body>
</html>
<link rel="stylesheet" href="style.css">
