<?php
session_start();
include "../db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user') {
    header("Location: ../login.php");
    exit();
}

$user = $_SESSION['user'];

/* 🔥 SHOW ALL DOCUMENTS (ADMIN + USERS) */
$res = $conn->query("SELECT * FROM documents ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Documents</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{ background:#f4f6f9; }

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

.card-doc{
    border-radius:12px;
    transition:0.3s;
}

.card-doc:hover{
    transform:scale(1.02);
}
</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
<h4>📁 USER PANEL</h4>

<a href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
<a href="documents.php"><i class="fa fa-folder"></i> Documents</a>
<a href="../logout.php"><i class="fa fa-sign-out"></i> Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

<h3>📄 All Documents</h3>

<a href="dashboard.php" class="btn btn-dark mb-3">
⬅ Back to Dashboard
</a>

<input type="text" id="search" class="form-control mb-3" placeholder="Search documents...">

<div class="row" id="docContainer">

<?php while($row = $res->fetch_assoc()){ ?>

<div class="col-md-4 mb-3 doc-item">

<div class="card card-doc shadow-sm p-3">

<h5><?= $row['title'] ?></h5>

<div class="mt-3 d-flex justify-content-between">

<button class="btn btn-info btn-sm"
data-bs-toggle="modal"
data-bs-target="#viewModal"
onclick="viewFile('../uploads/<?= $row['filename'] ?>')">
<i class="fa fa-eye"></i>
</button>

<a href="../uploads/<?= $row['filename'] ?>"
class="btn btn-success btn-sm" download>
<i class="fa fa-download"></i>
</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<!-- MODAL -->
<div class="modal fade" id="viewModal">
<div class="modal-dialog modal-xl">
<div class="modal-content">

<div class="modal-header">
<h5>Preview</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<iframe id="fileFrame" style="width:100%;height:600px;border:none;"></iframe>
</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function viewFile(file){
    let ext = file.split('.').pop().toLowerCase();
    let frame = document.getElementById("fileFrame");

    if(ext === "jpg" || ext === "jpeg" || ext === "png"){
        frame.src = file;
    }
    else if(ext === "pdf"){
        frame.src = file;
    }
    else{
        frame.src = file;
    }
}

// SEARCH FILTER
document.getElementById("search").addEventListener("keyup", function(){
    let value = this.value.toLowerCase();
    let items = document.querySelectorAll(".doc-item");

    items.forEach(item => {
        item.style.display = item.innerText.toLowerCase().includes(value) ? "" : "none";
    });
});
</script>

</body>
</html>