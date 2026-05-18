<?php
session_start();
include "../db.php";

/* ================= AUTH CHECK ================= */
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

/* ================= CREATE USER ================= */
if (isset($_POST['create'])) {

    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $conn->query("INSERT INTO users(name,email,password,role)
    VALUES('$name','$email','$password','$role')");

    header("Location: users.php?created=1");
    exit();
}

/* ================= DELETE USER ================= */
if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    // ❗ Prevent admin inuu is tirtiro
    if ($_SESSION['user']['id'] == $id) {
        header("Location: users.php?error=selfdelete");
        exit();
    }

    // ❗ Delete documents first (fix foreign key error)
    $conn->query("DELETE FROM documents WHERE uploaded_by = $id");

    // ❗ Then delete user
    $conn->query("DELETE FROM users WHERE id = $id");

    header("Location: users.php?deleted=1");
    exit();
}

/* ================= EDIT USER ================= */
$editUser = null;

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $editUser = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
}

/* ================= UPDATE USER ================= */
if (isset($_POST['update'])) {

    $id = (int)$_POST['id'];
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $role = $_POST['role'];

    if (!empty($_POST['password'])) {

        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $conn->query("UPDATE users SET 
            name='$name',
            email='$email',
            role='$role',
            password='$password'
            WHERE id=$id
        ");

    } else {

        $conn->query("UPDATE users SET 
            name='$name',
            email='$email',
            role='$role'
            WHERE id=$id
        ");
    }

    header("Location: users.php?updated=1");
    exit();
}

/* ================= FETCH USERS ================= */
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h3>👤 Users Management</h3>

<a href="dashboard.php" class="btn btn-dark mb-3">⬅ Back Dashboard</a>

<!-- ALERTS -->
<?php if(isset($_GET['created'])) { ?>
<div class="alert alert-success">User created successfully!</div>
<?php } ?>

<?php if(isset($_GET['updated'])) { ?>
<div class="alert alert-warning">User updated successfully!</div>
<?php } ?>

<?php if(isset($_GET['deleted'])) { ?>
<div class="alert alert-danger">User deleted successfully!</div>
<?php } ?>

<?php if(isset($_GET['error']) && $_GET['error']=="selfdelete") { ?>
<div class="alert alert-danger">You cannot delete your own account!</div>
<?php } ?>

<!-- ================= FORM ================= -->
<div class="card p-3 mb-3 shadow-sm">

<form method="POST">

<?php if($editUser){ ?>
    <input type="hidden" name="id" value="<?= $editUser['id'] ?>">
<?php } ?>

<div class="row">

<div class="col-md-3">
<input name="name" class="form-control"
value="<?= htmlspecialchars($editUser['name'] ?? '') ?>"
placeholder="Name" required>
</div>

<div class="col-md-3">
<input name="email" class="form-control"
value="<?= htmlspecialchars($editUser['email'] ?? '') ?>"
placeholder="Email" required>
</div>

<div class="col-md-3">
<input type="password" name="password" class="form-control"
placeholder="<?= $editUser ? 'New password (optional)' : 'Password' ?>"
<?= $editUser ? '' : 'required' ?>>
</div>

<div class="col-md-2">
<select name="role" class="form-control">
    <option value="user" <?= (isset($editUser) && $editUser['role']=='user')?'selected':'' ?>>User</option>
    <option value="admin" <?= (isset($editUser) && $editUser['role']=='admin')?'selected':'' ?>>Admin</option>
</select>
</div>

<div class="col-md-2">
<?php if($editUser){ ?>
    <button name="update" class="btn btn-warning w-100 mt-2">Update</button>
<?php } else { ?>
    <button name="create" class="btn btn-primary w-100 mt-2">Create</button>
<?php } ?>
</div>

</div>
</form>
</div>

<!-- ================= TABLE ================= -->
<div class="card shadow-sm">
<div class="card-body">

<table class="table table-striped">

<thead>
<tr>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php while($u = $users->fetch_assoc()){ ?>

<tr>
<td><?= htmlspecialchars($u['name']) ?></td>
<td><?= htmlspecialchars($u['email']) ?></td>

<td>
<span class="badge bg-<?= $u['role']=='admin' ? 'danger' : 'success' ?>">
<?= $u['role'] ?>
</span>
</td>

<td>
<a href="?edit=<?= $u['id'] ?>" class="btn btn-sm btn-warning">✏ Edit</a>

<a href="?delete=<?= $u['id'] ?>" class="btn btn-sm btn-danger"
onclick="return confirm('Delete this user?')">🗑 Delete</a>
</td>

</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>

</div>

</body>
</html>