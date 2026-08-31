<?php
include '../shared/db.php';

$course_name = "";
$update = false;
$id = 0;

if (isset($_GET['id']) || isset($_GET['edit'])) {
    $id = isset($_GET['id']) ? $_GET['id'] : $_GET['edit'];
    $update = true;
    
    $result = mysqli_query($conn, "SELECT * FROM courses WHERE id = $id");
    if ($row = mysqli_fetch_assoc($result)) {
        $course_name = $row['name'];
    }
}

if (isset($_POST['save_course'])) {
    $course_name = $_POST['course_name'];
    $id_hidden = $_POST['course_id'];

    if ($id_hidden > 0) {
        $conn->query("UPDATE courses SET name = '$course_name' WHERE id = $id_hidden");
    } else {
        $conn->query("INSERT INTO courses (name) VALUES ('$course_name')");
    }
    
    header('Location: list.php');
    exit();
}

include '../shared/nav.php';
?>

<div class="container mt-5">
    <div class="card shadow p-4 bg-white">
        <h2 class="mb-4 text-center fw-bold"><?php echo $update ? 'Edit Course' : 'Add New Course'; ?></h2>
        
        <form method="POST">
            <input type="hidden" name="course_id" value="<?php echo $id; ?>">

            <div class="mb-3">
                <label class="form-label fw-semibold">Course Name</label>
                <input type="text" name="course_name" value="<?php echo $course_name; ?>" class="form-control" required>
            </div>

            <button type="submit" name="save_course" class="btn btn-primary w-100 py-2 fw-bold">
                <?php echo $update ? 'Update Course' : 'Save Course'; ?>
            </button>
        </form>
    </div>
</div>