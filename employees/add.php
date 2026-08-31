<?php
include '../shared/db.php';

$emp_name = "";
$job_title = "";
$salary = "";
$hire_date = "";
$dept_id = "";
$update = false;
$id = 0;

if (isset($_GET['id']) || isset($_GET['edit'])) {
    $id = isset($_GET['id']) ? $_GET['id'] : $_GET['edit'];
    $update = true;
    
    $result = mysqli_query($conn, "SELECT * FROM employees WHERE emp_id = $id");
    if ($row_emp = mysqli_fetch_assoc($result)) {
        $emp_name = $row_emp['emp_name'];
        $job_title = $row_emp['job_title'];
        $salary = $row_emp['salary'];
        $hire_date = $row_emp['hire_date'];
        $dept_id = $row_emp['dept_id'];
    }
}

if(isset($_POST['save_employee'])) {
    $emp_name = $_POST['emp_name'];
    $job_title = $_POST['job_title'];
    $salary = $_POST['salary'];
    $hire_date = $_POST['hire_date'];
    $dept_id = $_POST['dept_id'];
    $id_hidden = $_POST['emp_id'];

    if ($id_hidden > 0) {
        $query = "UPDATE employees SET emp_name = '$emp_name', job_title = '$job_title', salary = '$salary', hire_date = '$hire_date', dept_id = '$dept_id' WHERE emp_id = $id_hidden";
    } else {
        $query = "INSERT INTO employees (emp_name, job_title, salary, hire_date, dept_id) VALUES ('$emp_name', '$job_title', '$salary', '$hire_date', '$dept_id')";
    }
    
    mysqli_query($conn, $query);
    header('Location: list.php');
    exit();
}

$departments = mysqli_query($conn, "SELECT * FROM departments");
include '../shared/nav.php';
?>

<div class="container mt-5">
    <div class="card shadow p-4 bg-white">
        <h2 class="mb-4 text-center fw-bold"><?php echo $update ? 'Edit Employee' : 'Add New Employee'; ?></h2>
        <form method="POST">
            <input type="hidden" name="emp_id" value="<?php echo $id; ?>">

            <div class="mb-3">
                <label class="form-label fw-semibold">Employee Name</label>
                <input type="text" name="emp_name" value="<?php echo $emp_name; ?>" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-semibold">Job Title</label>
                <input type="text" name="job_title" value="<?php echo $job_title; ?>" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Salary</label>
                <input type="number" name="salary" value="<?php echo $salary; ?>" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Hire Date</label>
                <input type="date" name="hire_date" value="<?php echo $hire_date; ?>" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Department</label>
                <select name="dept_id" class="form-control" required>
                    <option value="">Select Department</option>
                    <?php while($row = mysqli_fetch_assoc($departments)) { 
                        $d_id = isset($row['dept_id']) ? $row['dept_id'] : $row['id'];
                        $d_name = isset($row['dept_name']) ? $row['dept_name'] : $row['name'];
                        $selected = ($dept_id == $d_id) ? 'selected' : '';
                    ?>
                        <option value="<?php echo $d_id; ?>" <?php echo $selected; ?>>
                            <?php echo $d_name; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <button type="submit" name="save_employee" class="btn btn-primary w-100 py-2 fw-bold">
                <?php echo $update ? 'Update Employee' : 'Save Employee'; ?>
            </button>
        </form>
    </div>
</div>