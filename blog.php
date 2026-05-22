<?php 
include 'includes/header.php'; 
include 'includes/navbar.php'; 
include 'koneksi.php'; // Memanggil koneksi database

// Mengambil data artikel dari tabel di database
$query = mysqli_query($koneksi, "SELECT * FROM artikel ORDER BY id DESC");
?>

<style>
    .card-blog {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        border-radius: 15px;
        overflow: hidden;
    }
    .card-blog:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .card-img-top {
        height: 220px;
        object-fit: cover;
    }
    .badge-cat {
        font-size: 0.8rem;
        padding: 6px 12px;
        border-radius: 20px;
    }
</style>

<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold display-5" style="color: var(--genbi-blue);">GenBI <span class="text-warning">Journal</span></h2>
        <p class="text-muted">Wadah aspirasi, edukasi, dan karya tulis anggota GenBI.</p>
    </div>
    
    <div class="row g-4">
        
        <?php while ($row = mysqli_fetch_assoc($query)) : ?>
        <div class="col-md-4">
            <div class="card card-blog h-100 shadow-sm">
                <img src="<?php echo $row['gambar']; ?>" class="card-img-top" alt="<?php echo $row['judul']; ?>">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge bg-<?php echo $row['warna']; ?> badge-cat">
                            <?php echo $row['kategori']; ?>
                        </span>
                    </div>
                    <h5 class="card-title fw-bold mb-3"><?php echo $row['judul']; ?></h5>
                    <p class="card-text text-muted flex-grow-1">
                        <?php echo substr(strip_tags($row['isi']), 0, 100); ?>...
                    </p>
                    <div class="mt-3">
                        <a href="baca_artikel.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary w-100 rounded-pill fw-bold">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
        
    </div>
</div>

<?php include 'includes/footer.php'; ?>