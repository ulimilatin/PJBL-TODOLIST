<?php
session_start(); 
include "koneksi.php";

if(!isset($_SESSION['id_user'])) {
    header("location:login.php");
    exit;
}

$id_todo = $_GET['id_todo'];        
$title = $_GET['title'];           
$description = $_GET['description']; 
$id_category = $_GET['id_category']; 
$id_user = $_SESSION['id_user'];

$sql = "UPDATE todo SET 
        title = '$title', 
        description = '$description', 
        id_category = '$id_category' 
        WHERE id_todo = '$id_todo' AND id_user = '$id_user'"; 

$query = mysqli_query($koneksi, $sql);

if($query){
    header("location:index.php?edit=sukses");
} else {
    header("location:index.php?edit=gagal");
}
?>