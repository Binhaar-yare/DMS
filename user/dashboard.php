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

/* ===== COUNT USER DOCUMENTS ===== */
$count = $conn->query("
    SELECT COUNT(*) as total 
    FROM documents 
    WHERE uploaded_by = $user_id
")->fetch_assoc();

/* ===== RECENT DOCUMENTS ===== */
$docs = $conn->query("
    SELECT * 
    FROM documents 
    WHERE uploaded_by = $user_id
    ORDER BY id DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>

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
    background:linear-gradient(180deg,#111827,#0f172a);
    color:white;
    padding:20px;
}

.sidebar h4{
    text-align:center;
    margin-bottom:20px;
}

.sidebar a{
    display:block;
    color:#cbd5e1;
    padding:10px;
    text-decoration:none;
    border-radius:8px;
    margin:6px 0;
    transition:0.3s;
}

.sidebar a:hover{
    background:#1f2937;
    color:white;
    transform:translateX(5px);
}

/* CONTENT */
.content{
    margin-left:250px;
    padding:25px;
}

/* CARDS */
.card-box{
    background:linear-gradient(135deg,#3b82f6,#60a5fa);
    color:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 10px 20px rgba(0,0,0,0.1);
}

/* TABLE */
.table th{
    background:#111827;
    color:white;
}

.badge{
    padding:6px 10px;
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

<h3>👋 Welcome, <?= htmlspecialchars($user['name']) ?></h3>

<!-- STATS -->
<div class="row mt-3">

    <div class="col-md-4">
        <div class="card-box">
            <h5>📄 My Documents</h5>
            <h2><?= $count['total'] ?></h2>
        </div>
    </div>

</div>

<!-- RECENT FILES -->
<div class="card mt-4 p-3 shadow-sm">

<h5>📁 Recent Documents</h5>

<table class="table table-bordered mt-3">

<thead>
<tr>
    <th>Title</th>
    <th>Date</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php if($docs->num_rows > 0){ ?>

    <?php while($row = $docs->fetch_assoc()){ ?>

    <tr>
        <td><?= htmlspecialchars($row['title']) ?></td>

        <td>
            <?php
            if(!empty($row['created_at'])){
                echo date("d M Y, H:i", strtotime($row['created_at']));
            } else {
                echo "No date";
            }
            ?>
        </td>

        <td>
            <a href="../uploads/<?= $row['filename'] ?>"
               class="btn btn-success btn-sm" download>
               Download
            </a>
        </td>
    </tr>

    <?php } ?>

<?php } else { ?>

    <tr>
        <td colspan="3" class="text-center text-muted">
            No documents uploaded yet
        </td>
    </tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>