<?php
session_start();
include "../db.php";

/* ===== AUTH ===== */
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}

/* ===== DELETE (ADMIN ONLY) ===== */
if (isset($_GET['delete']) && $_SESSION['user']['role'] == 'admin') {

    $id = intval($_GET['delete']);

    $file = $conn->query("SELECT filename FROM documents WHERE id=$id")->fetch_assoc();

    if ($file) {
        $filepath = "../uploads/" . $file['filename'];
        if (file_exists($filepath)) {
            unlink($filepath);
        }
        $conn->query("DELETE FROM documents WHERE id=$id");
    }

    header("Location: documents.php");
    exit();
}

/* ===== FETCH DOCUMENTS ===== */
$res = $conn->query("SELECT * FROM documents ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Documents</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    background:#f4f6f9;
}
.container{
    margin-top:20px;
}
</style>
</head>

<body>

<div class="container">

<a href="dashboard.php" class="btn btn-dark mb-3">⬅ Back to Dashboard</a>

<h3>📄 Documents</h3>

<input type="text" id="search" class="form-control mb-3" placeholder="Search documents...">

<div class="card shadow-sm">
<div class="card-body">

<table class="table table-bordered" id="table">

<thead>
<tr>
    <th>Title</th>
    <th>Date</th> <!-- 🔥 NEW COLUMN -->
    <th>View</th>
    <th>Download</th>
    <?php if($_SESSION['user']['role'] == 'admin'){ ?>
    <th>Action</th>
    <?php } ?>
</tr>
</thead>

<tbody>

<?php while($row = $res->fetch_assoc()){ ?>

<tr>

<td><?= htmlspecialchars($row['title']) ?></td>

<!-- 🔥 DATE COLUMN -->
<td>
<?php
if(!empty($row['created_at'])){
    echo date("d M Y - H:i", strtotime($row['created_at']));
} else {
    echo "No date";
}
?>
</td>

<!-- VIEW -->
<td>
<button class="btn btn-info btn-sm"
data-bs-toggle="modal"
data-bs-target="#viewModal"
onclick="viewFile('../uploads/<?= $row['filename'] ?>')">
<i class="fa fa-eye"></i>
</button>
</td>

<!-- DOWNLOAD -->
<td>
<a class="btn btn-success btn-sm"
href="../uploads/<?= $row['filename'] ?>"
download>
<i class="fa fa-download"></i>
</a>
</td>

<!-- DELETE -->
<?php if($_SESSION['user']['role'] == 'admin'){ ?>
<td>
<a href="?delete=<?= $row['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this document?')">
<i class="fa fa-trash"></i>
</a>
</td>
<?php } ?>

</tr>

<?php } ?>

</tbody>

</table>

</div>
</div>

</div>

<!-- VIEW MODAL -->
<div class="modal fade" id="viewModal">
<div class="modal-dialog modal-xl">
<div class="modal-content">

<div class="modal-header">
<h5>Document Preview</h5>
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
    } else {
        frame.src = file;
    }
}

/* SEARCH */
document.getElementById("search").addEventListener("keyup", function(){
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#table tbody tr");

    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(value) ? "" : "none";
    });
});
</script>

</body>
</html>