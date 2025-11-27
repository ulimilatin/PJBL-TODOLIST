<?php
session_start(); 
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM user
        WHERE username = '$username' 
        AND password = '$password'";

$query = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($query);


if ($data) {
    $_SESSION['id_user'] = $data['id_user'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['name'] = $data['name']; 
    
    header("location:index.php?login=sukses");
    exit;
} else {
    header("location:login.php?login=gagal");
    exit;
}
?>