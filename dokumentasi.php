<?php 
include 'includes/header.php'; 
include 'includes/navbar.php'; 
include 'koneksi.php'; 

// Ambil semua data kegiatan dari database
$query = mysqli_query($koneksi, "SELECT * FROM kegiatan");
?>

<style>
    .card-blog {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        border-radius: 20px;
        overflow: hidden;
        background: #ffffff;
    }
    .card-blog:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
    .card-img-top {
        height: 250px;
        object-fit: cover;
    }
    .badge-cat {
        font-size: 0.75rem;
        padding: 6px 14px;
        border-radius: 20px;
    }
    .card-blog h5 {
        min-height: 3.5rem;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold display-5" style="color: var(--genbi-blue);">
            GenBI <span class="text-warning">Dokumentasi</span>
        </h2>
        <p class="text-muted">
            Arsip pelaksanaan program kerja GenBI UIN Sunan Gunung Djati Bandung
        </p>
    </div>

    <div class="row g-4">
        <?php while ($row = mysqli_fetch_assoc($query)) : 
            // Menentukan warna badge berdasarkan kategori
            $warna_badge = 'primary';
            if($row['kategori'] == 'Edukasi') $warna_badge = 'success';
            if($row['kategori'] == 'Event') $warna_badge = 'warning text-dark';
        ?>
        <div class="col-md-4">
            <div class="card card-blog h-100 shadow-sm">
                <img src="assets/img/2025-2026/Dokumentasi/<?php echo $row['gambar_utama']; ?>" class="card-img-top" alt="<?php echo $row['judul']; ?>">
                <div class="card-body p-4 d-flex flex-column"> 
                    <div class="mb-2 text-center">
                        <span class="badge bg-<?php echo $warna_badge; ?> badge-cat"><?php echo $row['kategori']; ?></span>
                    </div>

                    <h5 class="fw-bold mb-3 text-center">
                        <?php echo $row['judul']; ?>
                    </h5>

                    <a href="detail-dokumentasi.php?id=<?php echo $row['id']; ?>"
                       class="btn btn-outline-<?php echo ($row['kategori'] == 'Event') ? 'warning text-dark' : $warna_badge; ?> w-100 rounded-pill fw-bold mt-auto"> 
                        Lihat Dokumentasi
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div> 
</div> 
    
<?php include 'includes/footer.php'; ?>