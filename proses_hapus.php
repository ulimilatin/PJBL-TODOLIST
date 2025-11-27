<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id_user'])){
    header("location:login.php");
    exit;
}

if(!isset($_GET['id_todo']) || empty($_GET['id_todo'])){
    header("location:index.php?hapus=gagal");
    exit();
}

$id_todo = $_GET['id_todo'];
$id_user = $_SESSION['id_user'];

$sql = "DELETE FROM todo WHERE id_todo = $id_todo AND id_user = '$id_user'";
$query = mysqli_query($koneksi, $sql);

if($query){
    header("location:index.php?hapus=sukses");
    exit;
} else {
    header("location:index.php?hapus=gagal");
    exit;
}
?>