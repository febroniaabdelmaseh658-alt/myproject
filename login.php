<?php
session_start();
include 'shared/db.php';

$error = "";

if (isset($_POST['login'])) {
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (!empty($name) && !empty($password)) {
        $query = "SELECT * FROM users WHERE name = '$name'";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            
            if ($password === $row['password']) {
                $_SESSION['id'] = $row['id'];
                $_SESSION['username'] = $row['name'];

                header('Location: index.php');
                exit();
            } else {
                $error = "Incorrect Password!";
            }
        } else {
            $error = "Username not found!";
        }
    } else {
        $error = "Please fill in all fields!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - University System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #f7f5e8;">

    <div class="container mt-5 col-4">
        <div class="card shadow-sm p-4 bg-white rounded-4">
            <h3 class="mb-4 text-center fw-bold text-dark">System Login</h3>
            
            <?php if (!empty($error)) { ?>
                <div class="alert alert-danger py-2"><?php echo $error; ?></div>
            <?php } ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" name="login" class="btn btn-dark w-100 py-2 fw-bold">Login</button>
            </form>
        </div>
    </div>

</body>
</html>
