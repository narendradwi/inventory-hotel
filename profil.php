<?php
include "koneksi.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user']['id'];

$user = $db->query("SELECT * FROM users WHERE id=$id")->fetch();

if(isset($_POST['update'])){
    $username = $_POST['username'];

    if($_POST['password'] != ""){
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = $db->prepare("UPDATE users SET username=?, password=? WHERE id=?");
        $stmt->execute([$username,$password,$id]);
    } else {
        $stmt = $db->prepare("UPDATE users SET username=? WHERE id=?");
        $stmt->execute([$username,$id]);
    }

    $_SESSION['user']['username'] = $username;

    echo "<script>alert('Profil berhasil diupdate');window.location='profil.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Profil Saya</title>
<link rel="stylesheet" href="style.css">

<style>
.container {
    padding: 20px;
}

.profile-box {
    background: white;
    padding: 25px;
    border-radius: 15px;
    max-width: 400px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
}

button {
    width: 100%;
    padding: 10px;
    background: #2d2a72;
    color: white;
    border: none;
    border-radius: 8px;
}
</style>

</head>

<body>

<?php include "sidebar.php"; ?>

<div class="main">
<div class="container">

<h2>👤 Profil Saya</h2>

<div class="profile-box">

<form method="post">

<label>Username</label>
<input name="username" value="<?= $user['username'] ?>" required>

<label>Password Baru (opsional)</label>
<input name="password" type="password">

<button name="update">Update Profil</button>

</form>

</div>

</div>
</div>

</body>
</html>