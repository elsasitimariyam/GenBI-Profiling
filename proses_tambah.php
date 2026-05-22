<?php
include 'koneksi.php';

$judul = $_POST['judul'];
$kategori = $_POST['kategori'];
$isi = $_POST['isi'];
$gambar = "assets/img/" . $_FILES['gambar']['name'];

move_uploaded_file($_FILES['gambar']['tmp_name'], $gambar);

$query = "INSERT INTO artikel (judul, kategori, isi, gambar, warna, tanggal, penulis) 
          VALUES ('$judul', '$kategori', '$isi', '$gambar', 'primary', '19 Mei 2026', 'Admin')";

if(mysqli_query($koneksi, $query)) {
    echo "Artikel berhasil ditambah! <a href='admin_artikel.php'>Kembali</a>";
}
?>