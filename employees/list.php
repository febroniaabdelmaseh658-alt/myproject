<?php
include '../shared/db.php';
$select = "SELECT employees.*, departments.dept_name FROM employees JOIN departments ON employees.dept_id = departments.dept_id";
$data = mysqli_query($conn, $select);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employees List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body style="background-color: #f7f5e8;">

    <?php include '../shared/nav.php'; ?>

    <div class="container pt-5 col-10">
        <h2 class="text-center mb-4 fw-bold">Employees List</h2>
        
        <div class="card shadow-sm">
            <table class="table table-bordered text-center m-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Job Title</th>
                        <th>Salary</th>
                        <th>Hire Date</th>
                        <th>Department</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($data)) { 
                        $emp_id = isset($row['emp_id']) ? $row['emp_id'] : $row['id'];
                    ?>
                    <tr>
                        <td><?php echo $emp_id; ?></td>
                        <td><?php echo $row['emp_name']; ?></td>
                        <td><?php echo $row['job_title']; ?></td>
                        <td><?php echo $row['salary']; ?></td>
                        <td><?php echo $row['hire_date']; ?></td>
                        <td><?php echo $row['dept_name']; ?></td>
                        <td>
                            <a href="add.php?id=<?php echo $emp_id; ?>" class="btn btn-primary btn-sm me-1">Edit</a>
                            <a href="delete.php?id=<?php echo $emp_id; ?>" class="btn btn-danger btn-sm">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>