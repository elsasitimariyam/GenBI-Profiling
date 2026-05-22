<?php
session_start();
// Cek apakah admin sudah login, jika belum lempar ke halaman login
if(!isset($_SESSION['admin'])) { 
    header("Location: login.php"); 
    exit; 
}
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manajemen Artikel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manajemen Artikel</h2>
            <div>
                <a href="blog.php" class="btn btn-secondary btn-sm">Lihat Web</a>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>

        <a href="tambah_artikel.php" class="btn btn-primary mb-3">+ Tambah Artikel</a>
        
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($koneksi, "SELECT * FROM artikel ORDER BY id DESC");
                        while($row = mysqli_fetch_assoc($query)) {
                        ?>
                            <tr>
                                <td><?php echo $row['judul']; ?></td>
                                <td><span class="badge bg-info text-dark"><?php echo $row['kategori']; ?></span></td>
                                <td class="text-center">
                                    <a href="hapus_artikel.php?id=<?php echo $row['id']; ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Yakin ingin menghapus artikel ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>