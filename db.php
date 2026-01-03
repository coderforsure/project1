<?php
$conn = mysqli_connect("localhost","root","","quizdb");
if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}
?>
<link rel="stylesheet" href="style.css">
