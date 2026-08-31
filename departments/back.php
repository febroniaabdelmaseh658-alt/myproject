<?php
include '../shared/db.php';

// إضافة
if (isset($_GET['addDept'])) {
    $dept_name = $_GET['dept_name'];
    if (!empty($dept_name)) {
        $conn->query("INSERT INTO departments (dept_name) VALUES ('$dept_name')");
    }
    header("Location: list.php");
    exit();
}

// تعديل (Update)
if (isset($_GET['updateDept'])) {
    $id = $_GET['dept_id'];
    $dept_name = $_GET['dept_name'];
    $conn->query("UPDATE departments SET dept_name = '$dept_name' WHERE dept_id = $id");
    header("Location: list.php");
    exit();
}

// حذف (Delete)
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM departments WHERE dept_id = $id");
    header("Location: list.php");
    exit();
}
?>