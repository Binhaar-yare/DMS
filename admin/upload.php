<?php
session_start();
include "../db.php";

// ✅ CHECK LOGIN + ROLE
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != "admin") {
    header("Location: ../login.php");
    exit();
}

$error = "";
$success = "";

// ✅ Helper: convert PHP size (e.g. 100M) → bytes
function sizeToBytes($val) {
    $val = trim($val);
    $last = strtolower($val[strlen($val)-1]);
    $num = (int)$val;
    switch($last) {
        case 'g': $num *= 1024;
        case 'm': $num *= 1024;
        case 'k': $num *= 1024;
    }
    return $num;
}

$phpUploadMax = sizeToBytes(ini_get('upload_max_filesize'));
$phpPostMax   = sizeToBytes(ini_get('post_max_size'));

// ✅ HANDLE UPLOAD
if (isset($_POST['upload'])) {

    $title = trim($_POST['title']);

    $fileName = $_FILES['file']['name'] ?? '';
    $tmpName  = $_FILES['file']['tmp_name'] ?? '';
    $fileSize = $_FILES['file']['size'] ?? 0;
    $fileError = $_FILES['file']['error'] ?? 0;

    // 👉 adiga dooro xadkaaga (100MB)
    $MAX_SIZE = 100 * 1024 * 1024;

    if (empty($title) || empty($fileName)) {
        $error = "Fadlan geli title iyo file!";
    } else {

        $allowed = ['pdf', 'doc', 'docx', 'jpg', 'png', 'zip'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowed)) {
            $error = "File noocaan lama ogola!";
        } elseif ($fileError !== 0) {
            $error = "File upload error (code: $fileError)";
        } elseif ($fileSize > $MAX_SIZE) {
            $error = "File waa ka weyn yahay 100MB!";
        } elseif ($fileSize > $phpUploadMax || $fileSize > $phpPostMax) {
            $error = "Server-ka ayaa diiday file-ka (php.ini limit).";
        } else {

            // ✅ rename
            $newName = time() . "_" . rand(1000,9999) . "." . $fileExt;
            $destination = "../uploads/" . $newName;

            // ✅ ensure uploads folder exists
            if (!is_dir("../uploads")) {
                mkdir("../uploads", 0777, true);
            }

            if (move_uploaded_file($tmpName, $destination)) {

                $uid = $_SESSION['user']['id'];

                $stmt = $conn->prepare("INSERT INTO documents (title, filename, uploaded_by) VALUES (?, ?, ?)");
                $stmt->bind_param("ssi", $title, $newName, $uid);
                $stmt->execute();

                  $success = "Upload successful!";
                    header("Location: dashboard.php?success=1");
                    exit();
            } else {
                $error = "Upload failed! (permission or folder issue)";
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
</head>
<body>

<div class="container mt-5" style="max-width:600px;">

   

    <!-- INFO -->
    <!-- <div class="alert alert-info">
        Max Upload (PHP): <?php echo ini_get('upload_max_filesize'); ?> |
        Post Max: <?php echo ini_get('post_max_size'); ?>
    </div> -->

    <!-- ERROR -->
    <?php if(!empty($error)) { ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>

    <!-- SUCCESS -->
    <?php if(!empty($success)) { ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="title" class="form-control mb-3" placeholder="Document Title" required>

        <input type="file" name="file" class="form-control mb-3" required>

        <button type="submit" name="upload" class="btn btn-primary w-100">Upload</button>

    </form>

</div>

</body>
</html>