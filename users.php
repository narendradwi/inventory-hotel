<?php
include "koneksi.php";

// hanya admin
if($_SESSION['user']['role'] != 'admin'){
    echo "Akses ditolak!";
    exit;
}

// TAMBAH
if(isset($_POST['tambah'])){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $db->prepare("INSERT INTO users (username,password,role) VALUES (?,?,?)");
    $stmt->execute([$username,$password,$role]);
}

// UPDATE
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $username = $_POST['username'];
    $role = $_POST['role'];

    if($_POST['password'] != ""){
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $db->prepare("UPDATE users SET username=?, password=?, role=? WHERE id=?");
        $stmt->execute([$username,$password,$role,$id]);
    } else {
        $stmt = $db->prepare("UPDATE users SET username=?, role=? WHERE id=?");
        $stmt->execute([$username,$role,$id]);
    }
}

// HAPUS
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    $db->exec("DELETE FROM users WHERE id=$id");
}

// EDIT MODE
$edit = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $edit = $db->query("SELECT * FROM users WHERE id=$id")->fetch();
}

$users = $db->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manajemen User</title>
<link rel="stylesheet" href="style.css">

<style>
.container { padding: 20px; }

.card {
    background: white;
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 20px;
}

input, select {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
}

button {
    padding: 10px;
    background: #2d2a72;
    color: white;
    border: none;
    border-radius: 8px;
}

table {
    width: 100%;
    background: white;
    border-collapse: collapse;
}

th {
    background: #2d2a72;
    color: white;
    padding: 10px;
}

td {
    padding: 10px;
}
</style>

</head>

<body>

<?php include "sidebar.php"; ?>

<div class="main">
<div class="container">

<h2>👥 Manajemen User</h2>

<div class="card">

<form method="post">

<input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

<input name="username" placeholder="Username" required 
value="<?= $edit['username'] ?? '' ?>">

<input name="password" type="password" placeholder="Password (opsional)">

<select name="role">
    <option value="admin" <?= (isset($edit) && $edit['role']=='admin')?'selected':'' ?>>Admin</option>
    <option value="user" <?= (isset($edit) && $edit['role']=='user')?'selected':'' ?>>User</option>
</select>

<?php if($edit): ?>
<button name="update">Update</button>
<?php else: ?>
<button name="tambah">Tambah</button>
<?php endif; ?>

</form>

</div>

<div class="card">

<table>
<tr>
    <th>Username</th>
    <th>Role</th>
    <th>Aksi</th>
</tr>

<?php foreach($users as $u): ?>
<tr>
    <td><?= $u['username'] ?></td>
    <td><?= $u['role'] ?></td>
    <td>
        <a href="?edit=<?= $u['id'] ?>">Edit</a> |
        <a href="?hapus=<?= $u['id'] ?>" onclick="return confirm('Hapus user?')">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</div>

</div>
</div>

</body>
</html>