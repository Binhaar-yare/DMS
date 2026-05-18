<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    return; // stop if no login
}

$user = $_SESSION['user'];
?>

<div class="sidebar">

<h4>📁 DMS</h4>

<a href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
<a href="upload.php"><i class="fa fa-upload"></i> Upload</a>
<a href="documents.php"><i class="fa fa-folder"></i> Documents</a>

<?php if($user['role'] == 'admin'){ ?>
<a href="users.php"><i class="fa fa-users"></i> Users</a>
<?php } ?>

<a href="../logout.php"><i class="fa fa-sign-out"></i> Logout</a>

<!-- <button class="btn btn-sm btn-light mt-3" onclick="toggleDark()">🌙 Dark Mode</button> -->

</div>