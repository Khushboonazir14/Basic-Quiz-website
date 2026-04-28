<?php
include "config/db.php";

$id = $_GET['id'];

$sql = "DELETE FROM questions WHERE id=$id";
mysqli_query($conn, $sql);

header("Location: add_question.php");
exit();
?>