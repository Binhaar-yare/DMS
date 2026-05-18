<?php
session_start();

/* haddii user hore login yahay */
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] == "admin") {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: user/dashboard.php");
    }
    exit();
}

include "db.php";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $res->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user'] = $user; // 🔥 HALKAN WAA MUHIIM

        if ($user['role'] == "admin") {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: user/dashboard.php");
        }
        exit();

    } else {
        $error = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - DMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(120deg,#1e3c72,#2a5298);
            height:100vh;
        }
        .login-card {
            width: 380px;
            border-radius: 15px;
        }
    </style>
</head>

<body>

<div class="d-flex justify-content-center align-items-center" style="height:100vh;">

<div class="card login-card shadow p-4">

    <h3 class="text-center mb-3">📁 DMS Login</h3>

    <?php if(isset($error)) { ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php } ?>

    <form method="POST">

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter email" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>

        <button name="login" class="btn btn-primary w-100">Login</button>

    </form>

 

</div>

</div>

<!-- ===== BACK BUTTON FIX ===== -->
<script>
window.addEventListener("pageshow", function(event) {
    if (event.persisted) {
        window.location.reload();
    }
});
</script>

</body>
</html>