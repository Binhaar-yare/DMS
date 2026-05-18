<?php
session_start();
include "../db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$docs = $conn->query("SELECT COUNT(*) as total FROM documents")->fetch_assoc();
$users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body { background:#f4f6f9; }

.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    background:#111827;
    color:white;
    padding:20px;
}

.sidebar a{
    display:block;
    color:#cbd5e1;
    padding:10px;
    text-decoration:none;
}

.sidebar a:hover{
    background:#1f2937;
    color:white;
}

.content{
    margin-left:250px;
    padding:20px;
}
</style>

</head>

<body>

<!-- SIDEBAR -->
<?php include "../layout/sidebar.php"; ?>

<!-- CONTENT -->
<div class="content">

    <h3>Admin Dashboard</h3>

    <div class="row mt-3">

        <div class="col-md-4">
            <div class="bg-primary text-white p-3 rounded">
                Documents: <?= $docs['total'] ?>
            </div>
        </div>

        <div class="col-md-4">
            <div class="bg-success text-white p-3 rounded">
                Users: <?= $users['total'] ?>
            </div>
        </div>

        <div class="col-md-4">
            <div class="bg-warning text-white p-3 rounded">
                System Active
            </div>
        </div>

    </div>

</div>

<!-- 🌙 SCRIPT (HALKAN SAX AH) -->
<!-- <script>
function toggleDark(){
    document.body.classList.toggle("bg-dark");
    document.body.classList.toggle("text-white");
}
</script> -->

</body>
</html>