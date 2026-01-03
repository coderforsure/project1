<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location:login.php");
    exit;
}
include 'db.php';

$level = $_GET['level'];
$q = mysqli_query($conn,"SELECT * FROM questions WHERE level='$level' LIMIT 6");
?>

<html>
<body>
<h1>Quiz <?= ucfirst($level) ?> Level</h1>
<form action="result.php" method="post">

<?php
$i = 1;
while($row = mysqli_fetch_assoc($q)){
?>
<p>Q<?= $i++ ?>. <?= $row['question'] ?></p>

<input type="radio" name="q<?= $row['id'] ?>" value="<?= $row['opt1'] ?>"> <?= $row['opt1'] ?><br>
<input type="radio" name="q<?= $row['id'] ?>" value="<?= $row['opt2'] ?>"> <?= $row['opt2'] ?><br>
<input type="radio" name="q<?= $row['id'] ?>" value="<?= $row['opt3'] ?>"> <?= $row['opt3'] ?><br>
<input type="radio" name="q<?= $row['id'] ?>" value="<?= $row['opt4'] ?>"> <?= $row['opt4'] ?><br>

<input type="hidden" name="a<?= $row['id'] ?>" value="<?= $row['answer'] ?>">
<hr>
<?php } ?>

<button>Submit</button>
</form>
<script>
let totalQuestions = <?= mysqli_num_rows($q) ?>;
let progressBar = document.getElementById('progress-bar');
let radios = document.querySelectorAll('input[type=radio]');

radios.forEach(radio => {
    radio.addEventListener('change', () => {
        let answered = document.querySelectorAll('input[type=radio]:checked').length;
        progressBar.style.width = (answered/totalQuestions*100) + '%';
    });
});
</script>

</body>
</html>
<link rel="stylesheet" href="style.css">
