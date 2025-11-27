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
    <div class="container mt-4  ">
        <h1>Tambah Todo</h1>
        <form action="proses_tambah.php" method="GET">

            <div class="mb-3">
                <label for="title" class="form-label">Judul Todo</label>
                <input type="text" class="form-control" name="title" id="title" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control" name="description" id="description" rows="3"></textarea>
            </div>


            <div class="mb-3">
                <label for="id_category" class="form-label">Kategori</label>
                <select class="form-select" name="id_category" id="id_category" required>
                    <option value="">Pilih Kategori</option>
                    <?php
                    $kategori_query = mysqli_query($koneksi, "SELECT * FROM category");
                    while($kategori = mysqli_fetch_assoc($kategori_query)) {
                        echo "<option value='".$kategori['id_category']."'>".$kategori['category']."</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-4">
                <label for=""><strong>Status</strong></label>
                <select name="status" class="form-select" id="">
                    <option value="pending">Pending</option>
                    <option value="done">Done</option>
                </select>
            </div>
                
            <input type="submit" value="Simpan" class="btn btn-success">
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>