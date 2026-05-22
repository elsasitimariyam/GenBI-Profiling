<div class="container py-5">
    <h2>Tambah Artikel Baru</h2>
    <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
        <input type="text" name="judul" class="form-control mb-2" placeholder="Judul" required>
        <input type="text" name="kategori" class="form-control mb-2" placeholder="Kategori (contoh: Edukasi)">
        <textarea name="isi" class="form-control mb-2" rows="5" placeholder="Isi Artikel (HTML)"></textarea>
        <input type="file" name="gambar" class="form-control mb-2" required>
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>