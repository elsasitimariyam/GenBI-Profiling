<?php 
include 'includes/header.php'; 
include 'includes/navbar.php'; 
include 'koneksi.php'; // Panggil koneksi database

// Ambil seluruh data prestasi dari database
$query = mysqli_query($koneksi, "SELECT * FROM prestasi ORDER BY id ASC");
?>

<style>
    .card-prestasi {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        border-radius: 20px;
        overflow: hidden;
        background: #ffffff;
    }

    .card-prestasi:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }

    .card-img-top {
        height: 240px;
        object-fit: cover;
    }
</style>

<div class="container py-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold display-5" style="color: var(--genbi-blue);">
            Hall of Fame <span class="text-warning">(Prestasi GenBI UIN Bandung)</span>
        </h2>
        <p class="text-muted col-lg-8 mx-auto">
            Capaian individu dan kolektif yang mengharumkan nama GenBI UIN Bandung.
        </p>
    </div>

    <div class="row g-4">

        <?php while ($row = mysqli_fetch_assoc($query)) : ?>
        <div class="col-md-4">
            <div class="card card-prestasi h-100 shadow-sm">
                <img src="assets/img/2025-2026/Prestasi/<?php echo $row['gambar']; ?>" class="card-img-top" alt="<?php echo $row['judul_prestasi']; ?>" onerror="this.src='https://via.placeholder.com/800x600?text=No+Image'">
                <div class="card-body p-4 d-flex flex-column">
                    <h5 class="fw-bold mb-2"><?php echo $row['judul_prestasi']; ?></h5>
                    <p class="text-muted small mb-2 fw-bold" style="color: var(--genbi-blue);"><?php echo $row['nama_peraih']; ?></p>
                    <p class="text-muted flex-grow-1 mb-0">
                        <?php echo $row['deskripsi']; ?>
                    </p>
                </div>
            </div>
        </div>
        <?php endwhile; ?>

    </div>
</div>

<?php include 'includes/footer.php'; ?>