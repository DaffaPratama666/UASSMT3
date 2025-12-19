<?php
include 'koneksi.php';

// --- LOGIC CREATE & DELETE (Tetap Sama) ---
if (isset($_POST['upload'])) {
    $judul = $_POST['judul'];
    $desk  = $_POST['deskripsi'];
    $link  = $_POST['link'];
    $gambar = $_FILES['gambar']['name'];
    $file_tmp = $_FILES['gambar']['tmp_name'];
    move_uploaded_file($file_tmp, "images/".$gambar);

    $sql = "INSERT INTO projects (judul, deskripsi, gambar, link_project) VALUES ('$judul', '$desk', '$gambar', '$link')";
    mysqli_query($conn, $sql);
    echo "<script>alert('Project Berhasil Diupload!'); window.location='admin.php';</script>";
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM projects WHERE id = '$id'");
    header("Location: admin.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .btn-custom { background: #4e73df; color: white; border-radius: 50px; padding: 10px 30px; }
        .btn-custom:hover { background: #2e59d9; color: white; }
        .navbar-brand { font-weight: 600; letter-spacing: 1px; }
        .img-preview { border-radius: 8px; object-fit: cover; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-code"></i> Daffa Admin Panel</a>
            <div class="ms-auto">
                <a href="index.html" class="btn btn-outline-light btn-sm" target="_blank">Lihat Website</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card p-4">
                    <h4 class="mb-3 text-primary"><i class="fas fa-plus-circle"></i> Upload Project</h4>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Judul Project</label>
                            <input type="text" name="judul" class="form-control" placeholder="Contoh: Web Kasir" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi Singkat</label>
                            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelasin dikit..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Link Project/Github</label>
                            <input type="text" name="link" class="form-control" placeholder="https://...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Gambar Thumbnail</label>
                            <input type="file" name="gambar" class="form-control" required>
                        </div>
                        <button type="submit" name="upload" class="btn btn-custom w-100">Upload Sekarang</button>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card p-4">
                    <h4 class="mb-3 text-secondary"><i class="fas fa-list"></i> Daftar Project Aktif</h4>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Cover</th>
                                    <th>Info Project</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $q = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
                                while($d = mysqli_fetch_array($q)){
                                ?>
                                <tr>
                                    <td><img src="images/<?= $d['gambar'] ?>" class="img-preview" width="80" height="60"></td>
                                    <td>
                                        <strong><?= $d['judul'] ?></strong><br>
                                        <small class="text-muted"><?= substr($d['deskripsi'], 0, 50) ?>...</small>
                                    </td>
                                    <td>
                                        <a href="admin.php?hapus=<?= $d['id'] ?>" class="btn btn-danger btn-sm rounded-circle" onclick="return confirm('Hapus nih?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>