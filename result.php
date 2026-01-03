<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location:login.php");
    exit;
}

$score = 0;
foreach($_POST as $key => $value){
    if($key[0]=='q'){
        $id = substr($key,1);
        if($value == $_POST['a'.$id]){
            $score++;
        }
    }
}
?>

<html>
<body>
 <h1 class="score">Your Score: <?= $score ?>/6 ⭐</h1>

<?php
foreach($_POST as $key=>$value){
    if($key[0]=='q'){
        $id = substr($key,1);
        $correct = $_POST['a'.$id];
        echo "<p>Question $id: Your answer: $value <b>";
        if($value==$correct){
            echo "✅ Correct";
        } else {
            echo "❌ Wrong (Correct: $correct)";
        }
        echo "</b></p>";
    }
}
?>
<a href="index.php">Play Again</a>
</body>
</html>
<link rel="stylesheet" href="style.css">
