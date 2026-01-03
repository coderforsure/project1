<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location:login.php");
    exit;
}
?>

<html>
<head><title>Select Level</title></head>
<body>
<h1>Welcome <?= $_SESSION['user'] ?>!</h1>

<form action="quiz.php" method="get">
<select name="level">
<option value="easy">Easy</option>
<option value="medium">Medium</option>
<option value="hard">Hard</option>
</select><br><br>

<button>Start Quiz</button>
</form>

<br><a href="logout.php">Logout</a>
</body>
</html>
<link rel="stylesheet" href="style.css">
