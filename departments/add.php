<?php
include '../shared/db.php';

$dept_name = "";
$update_mode = false;
$dept_id = 0;

if (isset($_GET['edit'])) {
    $dept_id = $_GET['edit'];
    $update_mode = true;
    
    $result = mysqli_query($conn, "SELECT * FROM departments WHERE dept_id = $dept_id");
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $dept_name = $row['dept_name'];
    }
}

if (isset($_POST['save_dept'])) {
    $dept_name = $_POST['dept_name'];

    if (isset($_POST['update_id']) && $_POST['update_id'] > 0) {
        $id = $_POST['update_id'];
        $query = "UPDATE departments SET dept_name='$dept_name' WHERE dept_id=$id";
    } else {
        $query = "INSERT INTO departments (dept_name) VALUES ('$dept_name')";
    }
    
    mysqli_query($conn, $query);
    header('Location: list.php');
}

include '../shared/nav.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $update_mode ? 'Edit Department' : 'Add Department'; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body style="background-color: #f7f5e8;">
    <div class="container mt-5 col-6">
        <div class="card shadow p-4 bg-white">
            <h2 class="mb-4 text-center fw-bold">
                <?php echo $update_mode ? 'Edit Department' : 'Add New Department'; ?>
            </h2>
            <form method="POST">
                <input type="hidden" name="update_id" value="<?php echo $dept_id; ?>">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Department Name</label>
                    <input type="text" name="dept_name" value="<?php echo $dept_name; ?>" class="form-control" required>
                </div>

                <button type="submit" name="save_dept" class="btn btn-<?php echo $update_mode ? 'success' : 'primary'; ?> w-100 py-2 fw-bold">
                    <?php echo $update_mode ? 'Update Department' : 'Save Department'; ?>
                </button>
            </form>
        </div>
    </div>
</body>
</html>