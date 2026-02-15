<?php 
include 'includes/header.php'; 
include 'includes/navbar.php'; 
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
        object-fit: cover; /* Memotong gambar secara proporsional */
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
$id = $_GET['id'] ?? '';

$kegiatan = [
    'raker' => [
        'judul' => 'Rapat Kerja 2026: Menyatukan Potensi, Menggerakkan Aksi Demi Terwujudnya GenBI Unggul dan Berprestasi',
        'tanggal' => '6 Desember 2025',
        'deskripsi' => 'Rapat kerja dilaksanakan untuk menyusun arah gerak organisasi selama satu periode. Seluruh departemen mempresentasikan program kerja unggulan serta strategi pencapaiannya untuk memastikan sinergi antar departemen berjalan maksimal demi kemajuan organisasi.',
        // FOTO PERTAMA (index 0) adalah FOTO UTAMA. 
        // Ganti 'raker_utama.jpg' dengan nama file asli Anda di folder assets/img/
        'foto' => ['raker.jpg', 'raker1.jpg', 'raker2.jpg', 'raker3.jpg', 'raker4.jpg', 'raker5.jpg', 'raker6.jpg']
    ],
    'career-path' => [
        'judul' => 'GenBI Career Path 2026',
        'tanggal' => '07 Februari 2026',
        'deskripsi' => 'Kegiatan ini membantu anggota memahami dunia kerja melalui sesi bedah CV dan sharing session bersama praktisi profesional untuk membekali mahasiswa dengan soft skill yang dibutuhkan industri.',
        'foto' => ['gencar1.jpg', 'gencar2.jpg', 'gencar3.jpg']
    ],
    'youthfest' => [
        'judul' => 'GenBI Youthfest 2025: Festival Kreativitas',
        'tanggal' => '15-16 November 2025',
        'deskripsi' => 'Festival kreatif untuk generasi Z yang menggabungkan seni, literasi digital, kompetisi inovasi, dan hiburan edukatif untuk mendorong kreativitas mahasiswa di era digital.',
        'foto' => ['youthfest.jpeg', 'yf.jpeg', 'yf1.jpeg', 'yf2.jpeg']
    ]
];

if(isset($kegiatan[$id])):
    $data = $kegiatan[$id];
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
                <img src="assets/img/<?php echo $data['foto'][0]; ?>" alt="Dokumentasi Utama">
            </div>

            <div class="description-text">
                <?php echo $data['deskripsi']; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sidebar-gallery shadow-sm">
                <h5 class="fw-bold mb-3"><i class="bi bi-images me-2 text-danger"></i>Galeri Foto</h5>
                <div class="row g-2">
                    <?php foreach($data['foto'] as $foto): ?>
                        <div class="col-6">
                            <img src="assets/img/<?php echo $foto; ?>"
                                 class="img-fluid gallery-img shadow-sm"
                                 data-bs-toggle="modal"
                                 data-bs-target="#imageModal"
                                 onclick="showImage(this.src)"
                                 alt="Galeri">
                        </div>
                    <?php endforeach; ?>
                </div>
                <p class="small text-muted mt-3 mb-0 italic">* Klik gambar untuk memperbesar</p>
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