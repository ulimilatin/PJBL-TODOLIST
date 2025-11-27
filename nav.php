<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar bg-secondary text-white p-3">
        <span class="navbar-brand text-white">TodoList</span>
        <div>
            <a href="profil.php" class="text-white me-3 text-decoration-none">
                 <i class="bi bi-person"></i> <?= $_SESSION['name'] ?>
            </a>
            <a href="logout.php" class="text-white text-decoration-none">Logout</a>
        </div>
    </nav>
</body>
</html>