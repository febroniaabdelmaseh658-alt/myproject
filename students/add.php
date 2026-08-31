<?php
include '../shared/db.php';

$student_name = "";
$email = "";
$level = "";
$dept_id = "";
$course_id = "";
$update_mode = false;
$student_id = 0;

if (isset($_GET['edit'])) {
    $student_id = $_GET['edit'];
    $update_mode = true;
    
    $result = mysqli_query($conn, "SELECT * FROM students WHERE student_id = $student_id");
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $student_name = $row['student_name'];
        $email = $row['email'];
        $level = $row['level'];
        $dept_id = $row['dept_id'];
        $course_id = $row['course_id'];
    }
}

if (isset($_POST['save_student'])) {
    $student_name = $_POST['student_name'];
    $email = $_POST['email'];
    $level = $_POST['level'];
    $dept_id = $_POST['dept_id'];
    $course_id = $_POST['course_id'];

    if (isset($_POST['update_id']) && $_POST['update_id'] > 0) {
        $id = $_POST['update_id'];
        $query = "UPDATE students SET student_name='$student_name', email='$email', level='$level', dept_id='$dept_id', course_id='$course_id' WHERE student_id=$id";
    } else {
        $query = "INSERT INTO students (student_name, email, level, dept_id, course_id) VALUES ('$student_name', '$email', '$level', '$dept_id', '$course_id')";
    }
    
    mysqli_query($conn, $query);
    header('Location: list.php');
}

$departments = mysqli_query($conn, "SELECT * FROM departments");
$courses = mysqli_query($conn, "SELECT * FROM courses");
include '../shared/nav.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $update_mode ? 'Edit Student' : 'Add Student'; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body style="background-color: #f7f5e8;">
    <div class="container mt-5 col-6">
        <div class="card shadow p-4 bg-white">
            <h2 class="mb-4 text-center fw-bold">
                <?php echo $update_mode ? 'Edit Student Details' : 'Add New Student'; ?>
            </h2>
            <form method="POST">
                <input type="hidden" name="update_id" value="<?php echo $student_id; ?>">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Student Name</label>
                    <input type="text" name="student_name" value="<?php echo $student_name; ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" value="<?php echo $email; ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Level</label>
                    <input type="number" name="level" value="<?php echo $level; ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Department</label>
                    <select name="dept_id" class="form-control" required>
                        <option value="">Select Department</option>
                        <?php while($row = mysqli_fetch_assoc($departments)) { ?>
                            <option value="<?php echo $row['dept_id']; ?>" <?php if($dept_id == $row['dept_id']) echo 'selected'; ?>>
                                <?php echo $row['dept_name']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Course</label>
                    <select name="course_id" class="form-control" required>
                        <option value="">Select Course</option>
                        <?php while($row = mysqli_fetch_assoc($courses)) { ?>
                            <option value="<?php echo $row['id']; ?>" <?php if($course_id == $row['id']) echo 'selected'; ?>>
                                <?php echo $row['name']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <button type="submit" name="save_student" class="btn btn-<?php echo $update_mode ? 'success' : 'primary'; ?> w-100 py-2 fw-bold">
                    <?php echo $update_mode ? 'Update Student' : 'Save Student'; ?>
                </button>
            </form>
        </div>
    </div>
</body>
</html>