<?php
include "koneksi.php";

$id_todo = $_GET['id_todo'];

$sql = "SELECT * FROM todo WHERE id_todo = $id_todo";
$query = mysqli_query($koneksi, $sql);

$todo = mysqli_fetch_assoc($query);
?>

<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Todo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Edit Todo</h1>
        <form action="proses_edit.php" method="GET">
            <input type="hidden" name="id_todo" value="<?= $todo['id_todo']?>">

            <div class="mb-3">
                <label for="title" class="form-label">Judul Todo</label>
                <input type="text" class="form-control" name="title" id="title" value="<?= $todo['title'] ?>" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control" name="description" id="description" rows="3"><?= $todo['description']?></textarea>
            </div>


            <div class="mb-3">
                <label for="id_category" class="form-label">Kategori</label>
                <select class="form-select" name="id_category" id="id_category" required>
                    <?php
                    $kategori_query = mysqli_query($koneksi, "SELECT * FROM category");
                    while($kategori = mysqli_fetch_assoc($kategori_query)) {
                        echo "<option value='".$kategori['id_category']."'>".$kategori['category']."</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" name="status" id="status" required>
                    <?php
                    $status_query = mysqli_query($koneksi, "SELECT * FROM todo");
                    while($status = mysqli_fetch_assoc($status_query)) {
                        echo "<option value='".$status['id_todo']."'>".$status['status']."</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- <div class="mb-4">
                <label for=""><strong>Status</strong></label>
                <select name="status" class="form-select" id="">
                    <option value="pending">Pending</option>
                    <option value="done">Done</option>
                </select>
            </div> -->
                
            <input type="submit" value="Simpan" class="btn btn-success">
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>