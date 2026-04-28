<?php
include "config/db.php";

$sql = "SELECT * FROM questions";
$result = mysqli_query($conn, $sql);

$score = 0;

while ($row = mysqli_fetch_assoc($result)) {

    $question_name = "q" . $row['id'];

    if (
        isset($_POST[$question_name]) &&
        $_POST[$question_name] == $row['correct_answer']
    ) {
        $score++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<link rel="stylesheet" href="css/style.css"></head>
<body>
<?php
echo "<h2>Your Score: $score</h2>";
echo "<p>Quiz Submitted Successfully</p>"; ?>
</body></html> 
