<?php
include '../shared/db.php';


if (isset($_GET['addDoc'])) {
    $doc_name = $_GET['doc_name'];
    if (!empty($doc_name)) {
    
        $email = strtolower(str_replace(' ', '', $doc_name)) . rand(100, 999) . "@university.com";
        $conn->query("INSERT INTO doctors (doc_name, email) VALUES ('$doc_name', '$email')");
    }
    header("Location: list.php");
    exit();
}

if (isset($_GET['updateDoc'])) {
    $id = $_GET['doc_id'];
    $doc_name = $_GET['doc_name'];
    $conn->query("UPDATE doctors SET doc_name = '$doc_name' WHERE doc_id = $id");
    header("Location: list.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM doctors WHERE doc_id = $id");
    header("Location: list.php");
    exit();
}
?>