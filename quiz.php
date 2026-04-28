<?php
include "config/db.php";

$sql = "SELECT * FROM questions";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<link rel="stylesheet" href="css/style.css"></head>
<body>
<p>Time Left: <span id="timer">60</span> seconds</p>
<form id="quizForm" method="POST" action="result.php">
<?php while ($row = mysqli_fetch_assoc($result)) { ?>

    <h3><?php echo $row['question']; ?></h3>

    <input type="radio" 
    name="q<?php echo $row['id']; ?>" 
    value="<?php echo $row['option1']; ?>">
    <?php echo $row['option1']; ?><br>

    <input type="radio" 
    name="q<?php echo $row['id']; ?>" 
    value="<?php echo $row['option2']; ?>">
    <?php echo $row['option2']; ?><br>

    <input type="radio" 
    name="q<?php echo $row['id']; ?>" 
    value="<?php echo $row['option3']; ?>">
    <?php echo $row['option3']; ?><br>

    <input type="radio" 
    name="q<?php echo $row['id']; ?>" 
    value="<?php echo $row['option4']; ?>">
    <?php echo $row['option4']; ?><br><br>

<?php } ?>

<button type="submit">Submit Quiz</button>

</form>
<script>
let timeLeft = 60;

let timer = setInterval(function () {

    timeLeft--;

    document.getElementById("timer").innerText = timeLeft;

    if (timeLeft <= 0) {
        clearInterval(timer);
        alert("Time is up! Quiz will be submitted.");
        document.getElementById("quizForm").submit();
    }

}, 1000);
</script>
</body></html> 
