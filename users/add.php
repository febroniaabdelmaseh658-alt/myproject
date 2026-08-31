<?php
include '../shared/db.php';

$name = "";
$phone = "";
$update = false;
$id = 0;

if (isset($_GET['id']) || isset($_GET['edit'])) {
    $id = isset($_GET['id']) ? $_GET['id'] : $_GET['edit'];
    $update = true;
    
   
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
    if ($row = mysqli_fetch_assoc($result)) {
        $name = $row['name'];
        $phone = $row['phone'];
    }
}

if (isset($_POST['save_user'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $id_hidden = $_POST['user_id'];

    if ($id_hidden > 0) {
      
        $conn->query("UPDATE users SET name = '$name', phone = '$phone' WHERE id = $id_hidden");
    } else {
      
        $conn->query("INSERT INTO users (name, phone) VALUES ('$name', '$phone')");
    }
    
    header('Location: list.php');
    exit();
}

include '../shared/nav.php';
?>

<div class="container mt-5">
    <div class="card shadow p-4 bg-white">
        <h2 class="mb-4 text-center fw-bold"><?php echo $update ? 'Edit User' : 'Add New User'; ?></h2>
        
        <form method="POST">
            <input type="hidden" name="user_id" value="<?php echo $id; ?>">

            <div class="mb-3">
                <label class="form-label fw-semibold">User Name</label>
                <input type="text" name="name" value="<?php echo $name; ?>" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Phone</label>
                <input type="text" name="phone" value="<?php echo $phone; ?>" class="form-control" required>
            </div>

            <button type="submit" name="save_user" class="btn btn-primary w-100 py-2 fw-bold">
                <?php echo $update ? 'Update User' : 'Save User'; ?>
            </button>
        </form>
    </div>
</div>