<?php
include 'db.php';
$msg = "";

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($check) > 0){
        $msg = "Username already taken!";
    } else {
        mysqli_query($conn,"INSERT INTO users (username,password) VALUES ('$username','$password')");
        $msg = "Registered! <a href='login.php'>Login here</a>";
    }
}
?>

<html>
<head><title>Register</title></head>
<body>
<h1>Register</h1>

<form method="post">
<input type="text" name="username" placeholder="Username" required><br><br>
<input type="password" name="password" placeholder="Password" required><br><br>
<button name="register">Register</button>
</form>

<p><?= $msg ?></p>
<p>Already have account? <a href="login.php">Login</a></p>
</body>
</html>
<link rel="stylesheet" href="style.css">
