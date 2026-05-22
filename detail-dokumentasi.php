<?php 
include 'includes/header.php'; 
include 'includes/navbar.php'; 
include 'koneksi.php'; // Panggil koneksi database
?>

<style>
    /* Agar foto utama memiliki ukuran konsisten dan tidak gepeng */
    .main-img-container {
        width: 100%;
        height: 450px;
        overflow: hidden;
        border-radius: 15px;
    }
    .main-img-container img {
        width: 100%;
        height: 100%;
        object-fit: cover; 
    }
    /* Thumbnail Galeri */
    .gallery-img {
        cursor: pointer;
        transition: all .3s ease;
        height: 120px;
        width: 100%;
        object-fit: cover;
        border-radius: 10px;
    }
    .gallery-img:hover {
        transform: scale(1.05);
        filter: brightness(0.8);
    }
    /* Teks Deskripsi Justify */
    .description-text {
        text-align: justify;
        text-justify: inter-word;
        line-height: 1.8;
        font-size: 1.1rem;
        color: #4a4a4a;
    }
    .sidebar-gallery {
        background-color: #f8f9fa;
        border-radius: 15px;
        padding: 20px;
    }
</style>

<div class="container py-5">

<?php
// Ambil ID dari URL dengan pengamanan fungsi mysqli_real_escape_string
$id = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';

// 1. Query untuk mengambil detail kegiatan utama
$query_kegiatan = mysqli_query($koneksi, "SELECT * FROM kegiatan WHERE id = '$id'");
$data = mysqli_fetch_assoc($query_kegiatan);

// Jika kegiatan ditemukan di database
if($data):
    
    // 2. Query untuk mengambil semua foto galeri yang terkait dengan kegiatan ini
    $query_galeri = mysqli_query($koneksi, "SELECT foto FROM galeri_kegiatan WHERE kegiatan_id = '$id'");
?>
    <a href="dokumentasi.php" class="text-decoration-none text-muted mb-3 d-inline-block">
        <i class="bi bi-arrow-left"></i> Kembali ke Dokumentasi
    </a>

    <h2 class="fw-bold mb-2" style="color: var(--genbi-blue);"><?php echo $data['judul']; ?></h2>
    <p class="text-muted mb-4">
        <i class="bi bi-calendar-check me-2"></i>Dilaksanakan pada: <?php echo $data['tanggal']; ?>
    </p>

    <hr>

    <div class="row mt-4">
        <div class="col-lg-8 mb-4">
            <div class="main-img-container shadow-sm mb-4">
                <img src="assets/img/2025-2026/Dokumentasi/<?php echo rawurlencode($data['gambar_utama']); ?>" alt="Dokumentasi Utama" onerror="this.src='https://via.placeholder.com/800x450?text=Gambar+Tidak+Ditemukan'">
            </div>

            <div class="description-text">
                <?php echo $data['deskripsi']; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sidebar-gallery shadow-sm">
                <h5 class="fw-bold mb-3"><i class="bi bi-images me-2 text-danger"></i>Galeri Foto</h5>
                <div class="row g-2">
                    
                    <?php while($galeri = mysqli_fetch_assoc($query_galeri)): ?>
                        <div class="col-6">
                            <img src="assets/img/2025-2026/Dokumentasi/<?php echo rawurlencode($galeri['foto']); ?>"
                                 class="img-fluid gallery-img shadow-sm"
                                 data-bs-toggle="modal"
                                 data-bs-target="#imageModal"
                                 onclick="showImage(this.src)"
                                 onerror="this.src='https://via.placeholder.com/150x120?text=Error'"
                                 alt="Galeri">
                        </div>
                    <?php endwhile; ?>

                </div>
                <p class="small text-muted mt-3 mb-0 fst-italic">* Klik gambar untuk memperbesar</p>
            </div>
        </div>
    </div>

<?php else: ?>
    <div class="text-center py-5">
        <i class="bi bi-exclamation-triangle display-1 text-warning"></i>
        <h3 class="mt-3">Dokumentasi tidak ditemukan.</h3>
        <a href="dokumentasi.php" class="btn btn-primary mt-3 rounded-pill px-4">Kembali</a>
    </div>
<?php endif; ?>

</div>

<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-header border-0 p-0">
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="modalImage" src="" class="img-fluid rounded shadow-lg">
            </div>
        </div>
    </div>
</div>

<script>
function showImage(src) {
    document.getElementById('modalImage').src = src;
}
</script>

<?php include 'includes/footer.php'; ?>