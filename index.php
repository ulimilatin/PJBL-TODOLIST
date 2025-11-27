<?php 
session_start();
include 'koneksi.php'; 

if(!isset($_SESSION['id_user'])) {
    header("location:login.php");
    exit;
}

$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';

$user_id = $_SESSION['id_user'];
$sql = "SELECT t.*, c.category FROM todo t
        JOIN category c ON t.id_category = c.id_category
        WHERE t.id_user = '$user_id'";

        
if ($category) $sql .= " AND t.id_category = '$category'";
if ($search) $sql .= " AND t.title LIKE '%$search%'";

$return = mysqli_query($koneksi, $sql);

$todos = [];
while($row = mysqli_fetch_assoc($return)) {
    $todos[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>TodoList</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>
<?php include "nav.php" ?>

    <div class="container mt-4">
        <form method="GET" class="row mb-3">
            <div class="col">
                <select name="category" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    <option value="1" <?= $category=='1'?'selected':'' ?>>Work</option>
                    <option value="2" <?= $category=='2'?'selected':'' ?>>Personal</option>
                    <option value="3" <?= $category=='3'?'selected':'' ?>>Other</option>
                </select>
            </div>
            <div class="col">
                <input type="text" name="search" class="form-control" placeholder="Cari..." value="<?= $search ?>">
            </div>
            <div class="col">
                <button type="submit" class="btn btn-primary w-100">Cari</button>
            </div>
        </form>

        <div class="text-center mb-3">
            <a href="tambah.php" class="btn btn-success"> TAMBAH TODO </a>
        </div>

        <div class="row">
            <div class="col-md-6">
                <h4>PENDING</h4>
                <?php 
                $has_pending = false;
                foreach($todos as $todo): 
                    if($todo['status'] == 'pending'): 
                    $has_pending = true;
                ?>

                <div class="card mb-2">
                    <div class="card-body">

                    <h3><?= $todo['title']?></h3>
                        <p><?= $todo['description'] ?></p>
                        <span class="badge bg-secondary"><?= $todo['category'] ?></span>
                        
                        <div class="mt-2">
                            <a href="edit.php?id_todo=<?= $todo['id_todo'] ?>" class="btn btn-sm btn-primary"> Edit</a>

                            <a href="proses_hapus.php?id_todo=<?= $todo['id_todo'] ?>" class="btn btn-sm btn-danger" 
                               onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>

                            <a href="proses_status.php?id_todo=<?= $todo['id_todo'] ?>&status=done" class="btn btn-sm btn-success">Selesai</a>
                        </div>
                    </div>
                </div>
                <?php endif; endforeach; ?>
            </div>
            
            <div class="col-md-6">
                <h4>DONE</h4>
                <?php 
                $has_done = false;
                foreach($todos as $todo): 
                    if($todo['status'] == 'done'): 
                    $has_done = true;
                ?>
                <div class="card mb-2">
                    <div class="card-body">
                         <h3><?= $todo['title']?></h3>
                        <p class="text-decoration-line-through"><?= $todo['description'] ?></p>
                        <span class="badge bg-success"><?= $todo['category'] ?></span>
                        
                        <div class="mt-2">
                            <a href="edit.php?id_todo=<?= $todo['id_todo'] ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="proses_hapus.php?id_todo=<?= $todo['id_todo'] ?>" class="btn btn-sm btn-danger" 
                               onclick="return confirm('Yakin?')">Hapus</a>
                            <a href="proses_status.php?id_todo=<?= $todo['id_todo'] ?>&status=pending" class="btn btn-sm btn-warning">Batal</a>
                        </div>
                    </div>
                </div>
                <?php endif; endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>