<?php
include '../shared/db.php';

$doc_name = "";
$update_mode = false;
$id = 0;

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $update_mode = true;
    $result = $conn->query("SELECT * FROM doctors WHERE doc_id = $id");
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $doc_name = $row['doc_name'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $update_mode ? 'Update Doctor' : 'Add Doctor'; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body style="background-color: #f7f5e8;">

    <?php include '../shared/nav.php'; ?>

    <div class="container col-6 pt-5">
        <div class="card p-4 shadow-sm" style="background-color: #ffffff;">
            <h2 class="text-center mb-2"><?php echo $update_mode ? 'Update Doctor' : 'Add Doctor'; ?></h2>
            <p class="text-center text-muted mb-4">
                <?php echo $update_mode ? 'Edit doctor name below.' : 'Enter doctor information below.'; ?>
            </p>
            
            <form action="back.php" method="GET">
                <input type="hidden" name="doc_id" value="<?php echo $id; ?>">
                
                <div class="mb-3">
                    <label class="form-label">Doctor Name</label>
                    <input type="text" name="doc_name" class="form-control" value="<?php echo $doc_name; ?>" placeholder="Enter doctor name" required>
                </div>

                <?php if ($update_mode): ?>
                    <button type="submit" name="updateDoc" class="btn btn-warning w-100 fw-bold">Update Doctor</button>
                <?php else: ?>
                    <button type="submit" name="addDoc" class="btn btn-primary w-100">Add Doctor</button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>