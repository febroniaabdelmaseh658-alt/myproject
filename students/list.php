<?php
include '../shared/db.php';
$select = "SELECT students.*, departments.dept_name, courses.name AS course_name 
           FROM students 
           LEFT JOIN departments ON students.dept_id = departments.dept_id
           LEFT JOIN courses ON students.course_id = courses.id";
$data = mysqli_query($conn, $select);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body style="background-color: #f7f5e8;">

    <?php include '../shared/nav.php'; ?>

    <div class="container pt-5 col-10">
        <h2 class="text-center mb-4 fw-bold">Students List</h2>
        
        <div class="card shadow-sm">
            <table class="table table-bordered text-center m-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Level</th>
                        <th>Department</th>
                        <th>Course</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($data)) { ?>
                    <tr>
                        <td><?php echo $row['student_id']; ?></td>
                        <td><?php echo $row['student_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['level']; ?></td>
                        <td><?php echo isset($row['dept_name']) ? $row['dept_name'] : 'No Dept'; ?></td>
                        <td><?php echo isset($row['course_name']) ? $row['course_name'] : 'No Course'; ?></td>
                        <td>
                            <a href="add.php?edit=<?php echo $row['student_id']; ?>" class="btn btn-primary btn-sm me-1">Edit</a>
                            <a href="delete.php?id=<?php echo $row['student_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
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