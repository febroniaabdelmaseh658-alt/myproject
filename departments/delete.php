<?php
include '../shared/db.php';
$id = $_GET['id'];
$query = "DELETE FROM departments WHERE dept_id = $id";
mysqli_query($conn, $query);
header('Location: list.php');
?>