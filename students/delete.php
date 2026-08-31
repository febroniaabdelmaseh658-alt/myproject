<?php
include '../shared/db.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM students WHERE student_id = '$id'");
    header('Location: list.php');
}
?>