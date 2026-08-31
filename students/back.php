<?php
include '../shared/db.php';


$columns_res = $conn->query("SHOW COLUMNS FROM students");
$cols = [];
while ($c = $columns_res->fetch_assoc()) {
    $cols[] = $c['Field'];
}
$id_col = $cols[0];   
$name_col = $cols[1]; 

if (isset($_GET['addStudent'])) {
    $st_name = $_GET['st_name'];
    if (!empty($st_name)) {
        $unique_id = time() . rand(100, 999);
        $email = strtolower(str_replace(' ', '', $st_name)) . $unique_id . "@student.com";
        
        if (in_array('email', $cols)) {
            $conn->query("INSERT INTO students (`$name_col`, `email`) VALUES ('$st_name', '$email')");
        } else {
            $conn->query("INSERT INTO students (`$name_col`) VALUES ('$st_name')");
        }
    }
    header("Location: list.php");
    exit();
}

if (isset($_GET['updateStudent'])) {
    $id = $_GET['st_id'];
    $st_name = $_GET['st_name'];
    $conn->query("UPDATE students SET `$name_col` = '$st_name' WHERE `$id_col` = $id");
    header("Location: list.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM students WHERE `$id_col` = $id");
    header("Location: list.php");
    exit();
}
?>