<?php
include "config/db.php";

if (isset($_POST['submit'])) {

    $question = $_POST['question'];
    $option1 = $_POST['option1'];
    $option2 = $_POST['option2'];
    $option3 = $_POST['option3'];
    $option4 = $_POST['option4'];
    $correct = $_POST['correct'];

    $sql = "INSERT INTO questions 
    (question, option1, option2, option3, option4, correct_answer)
    VALUES 
    ('$question', '$option1', '$option2', '$option3', '$option4', '$correct')";

    mysqli_query($conn, $sql);

    echo "Question added successfully";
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
<form method="POST">

    <input type="text" name="question" placeholder="Enter Question" required><br>

    <input type="text" name="option1" placeholder="Option 1" required><br>

    <input type="text" name="option2" placeholder="Option 2" required><br>

    <input type="text" name="option3" placeholder="Option 3" required><br>

    <input type="text" name="option4" placeholder="Option 4" required><br>

    <input type="text" name="correct" placeholder="Correct Answer" required><br>

    <button type="submit" name="submit">Add Question</button>

</form>
</body>
<html><?php
$sql = "SELECT * FROM questions";
$result = mysqli_query($conn, $sql);

echo "<h2>All Questions</h2>";

while($row = mysqli_fetch_assoc($result)) {
    echo "<div style='border:1px solid #ccc; padding:10px; margin:10px;'>";

    echo "<b>Q:</b> " . $row['question'] . "<br>";
    echo "A1: " . $row['option1'] . "<br>";
    echo "A2: " . $row['option2'] . "<br>";
    echo "A3: " . $row['option3'] . "<br>";
    echo "A4: " . $row['option4'] . "<br>";
    echo "<b>Correct:</b> " . $row['correct_answer'] . "<br>";

    echo "<a href='delete.php?id=".$row['id']."' onclick='return confirm(\"Are you sure?\")'>
    Delete</a>";

    echo "</div>";
}
?>