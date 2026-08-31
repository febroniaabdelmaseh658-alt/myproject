<?php
session_start();
include '../shared/db.php';
$select = "SELECT * FROM doctors";
$data = mysqli_query($conn, $select);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctors List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body style="background-color: #f7f5e8;">

    <?php include '../shared/nav.php'; ?>

    <div class="container pt-5 col-8">
        <h2 class="text-center mb-4 fw-bold">Doctors</h2>
        
        <div class="card shadow-sm">
            <table class="table table-bordered text-center m-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Doctor ID</th>
                        <th>Name</th>
                        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
                            <th>Action</th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($data)) { ?>
                    <tr>
                        <td><?php echo $row['doc_id']; ?></td>
                        <td><?php echo $row['doc_name']; ?></td>
                        
                        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="delete_doctor.php?id=<?php echo $row['doc_id']; ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Are you sure you want to delete this doctor?');">
                                    Delete
                                </a>

                                <a href="edit_doctor.php?id=<?php echo $row['doc_id']; ?>" 
                                   class="btn btn-sm text-white" 
                                   style="background-color: #37517e;">
                                    Edit
                                </a>
                            </div>
                        </td>
                        <?php } ?>

                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>