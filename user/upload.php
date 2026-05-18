<?php
session_start();
include "../db.php";

/* ===== AUTH ===== */
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}

$user = $_SESSION['user'];
$user_id = $user['id'];

$error = "";
$success = "";

/* ===== HANDLE UPLOAD ===== */
if (isset($_POST['upload'])) {

    $title = trim($_POST['title']);

    $fileName = $_FILES['file']['name'];
    $tmpName  = $_FILES['file']['tmp_name'];
    $fileSize = $_FILES['file']['size'];
    $fileError = $_FILES['file']['error'];

    if (empty($title) || empty($fileName)) {
        $error = "Fadlan geli title iyo file!";
    } else {

        $allowed = ['pdf','doc','docx','jpg','png','zip'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $error = "File type lama ogola!";
        } elseif ($fileError !== 0) {
            $error = "Upload error dhacay!";
        } elseif ($fileSize > 100 * 1024 * 1024) {
            $error = "File waa ka weyn yahay 100MB!";
        } else {

            /* rename file */
            $newName = time() . "_" . rand(1000,9999) . "." . $ext;
            $path = "../uploads/" . $newName;

            if (!is_dir("../uploads")) {
                mkdir("../uploads", 0777, true);
            }

            if (move_uploaded_file($tmpName, $path)) {

                $stmt = $conn->prepare("
                    INSERT INTO documents (title, filename, uploaded_by, created_at)
                    VALUES (?, ?, ?, NOW())
                ");

                $stmt->bind_param("ssi", $title, $newName, $user_id);
                $stmt->execute();

                $success = "Upload successful!";

            } else {
                $error = "Upload failed!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Document</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
    font-family:Arial;
}

/* SIDEBAR */
.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    background:#111827;
    color:white;
    padding:20px;
}

.sidebar a{
    display:block;
    color:#cbd5e1;
    padding:10px;
    text-decoration:none;
    border-radius:8px;
    margin:6px 0;
}

.sidebar a:hover{
    background:#1f2937;
    color:white;
}

/* CONTENT */
.content{
    margin-left:250px;
    padding:25px;
}

/* CARD */
.card-upload{
    max-width:500px;
    margin:auto;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 20px rgba(0,0,0,0.1);
    background:white;
}
</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

<h4>👤 USER PANEL</h4>

<a href="dashboard.php">🏠 Dashboard</a>
<a href="upload.php">⬆ Upload</a>
<a href="documents.php">📂 My Documents</a>
<a href="../logout.php">🚪 Logout</a>

</div>

<!-- CONTENT -->
<div class="content">

<div class="card-upload">

<h3 class="text-center">⬆ Upload Document</h3>

<!-- ERROR -->
<?php if(!empty($error)){ ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php } ?>

<!-- SUCCESS -->
<?php if(!empty($success)){ ?>
    <div class="alert alert-success"><?= $success ?></div>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

    <label>Document Title</label>
    <input type="text" name="title" class="form-control mb-3" required>

    <label>Select File</label>
    <input type="file" name="file" class="form-control mb-3" required>

    <button type="submit" name="upload" class="btn btn-primary w-100">
        Upload
    </button>

</form>

</div>

</div>

</body>
</html>