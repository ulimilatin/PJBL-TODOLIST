<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id_user'])){
    header("location:login.php");
    exit;
}

$title = $_GET['title'];
$description = $_GET['description'];
$id_category = $_GET['id_category'];
$id_user = $_SESSION['id_user'];

$sql = "INSERT INTO todo (title, description, id_category, id_user)
        VALUES ('$title','$description','$id_category','$id_user')";

$query = mysqli_query($koneksi,$sql);

if($query){
    header("location:index.php?tambah=sukses");
    exit;
} else{
    header("location:index.php?tambah=gagal");
    exit;
}
?>