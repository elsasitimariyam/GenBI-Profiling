<?php
session_start();
if(!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Dokumentasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manajemen Dokumentasi</h2>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
    <a href="tambah_dokumentasi.php" class="btn btn-primary mb-3">+ Tambah Kegiatan</a>
    <table class="table bg-white shadow-sm rounded">
        <thead class="table-dark">
            <tr><th>Judul Kegiatan</th><th>Kategori</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php
            $q = mysqli_query($koneksi, "SELECT * FROM kegiatan ORDER BY id DESC");
            while($row = mysqli_fetch_assoc($q)) {
                echo "<tr>
                        <td>{$row['judul']}</td>
                        <td>{$row['kategori']}</td>
                        <td>
                            <a href='hapus_dokumentasi.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Hapus kegiatan ini?\")'>Hapus</a>
                        </td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>

### 2. File `tambah_dokumentasi.php` (Form Input)
Form ini mendukung pemilihan banyak file sekaligus untuk galeri.

```php
<div class="container py-5">
    <h2>Tambah Dokumentasi Baru</h2>
    <form action="proses_tambah_dokumentasi.php" method="POST" enctype="multipart/form-data">
        <input type="text" name="id" class="form-control mb-2" placeholder="ID (contoh: raker-2025)" required>
        <input type="text" name="judul" class="form-control mb-2" placeholder="Judul Kegiatan" required>
        <input type="text" name="tanggal" class="form-control mb-2" placeholder="Tanggal (contoh: 12 Mei 2026)">
        <select name="kategori" class="form-control mb-2">
            <option value="Internal">Internal</option>
            <option value="Edukasi">Edukasi</option>
            <option value="Event">Event</option>
        </select>
        <textarea name="deskripsi" class="form-control mb-2" rows="4" placeholder="Deskripsi Lengkap"></textarea>
        
        <label class="small fw-bold">Foto Utama (Cover):</label>
        <input type="file" name="gambar_utama" class="form-control mb-3" required>
        
        <label class="small fw-bold">Foto Galeri (Bisa pilih banyak):</label>
        <input type="file" name="galeri[]" class="form-control mb-3" multiple>
        
        <button type="submit" class="btn btn-success">Simpan Dokumentasi</button>
    </form>
</div>

### 3. File `proses_tambah_dokumentasi.php` (Logika Upload)
Ini adalah "otak" yang memproses banyak foto sekaligus.

```php
<?php
include 'koneksi.php';

$id = $_POST['id'];
$judul = $_POST['judul'];
$tanggal = $_POST['tanggal'];
$kategori = $_POST['kategori'];
$deskripsi = $_POST['deskripsi'];

// 1. Upload Gambar Utama
$utama_name = $_FILES['gambar_utama']['name'];
move_uploaded_file($_FILES['gambar_utama']['tmp_name'], "assets/img/" . $utama_name);

// 2. Simpan ke Tabel Kegiatan
mysqli_query($koneksi, "INSERT INTO kegiatan VALUES ('$id', '$judul', '$tanggal', '$deskripsi', '$kategori', '$utama_name')");

// 3. Proses Multi-upload Galeri
if(!empty($_FILES['galeri']['name'][0])) {
    foreach($_FILES['galeri']['tmp_name'] as $key => $tmp_name) {
        $foto_name = $_FILES['galeri']['name'][$key];
        move_uploaded_file($tmp_name, "assets/img/" . $foto_name);
        
        // Simpan setiap foto ke tabel galeri_kegiatan
        mysqli_query($koneksi, "INSERT INTO galeri_kegiatan (kegiatan_id, foto) VALUES ('$id', '$foto_name')");
    }
}

header("Location: admin_dokumentasi.php");
?>
