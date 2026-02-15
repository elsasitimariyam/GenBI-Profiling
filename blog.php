<?php include 'includes/header.php'; include 'includes/navbar.php'; ?>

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
        <h2 class="fw-bold display-5" style="color: var(--genbi-blue);">GenBI <span class="text-warning">Menulis</span></h2>
        <p class="text-muted">Wadah aspirasi, edukasi, dan karya tulis anggota GenBI.</p>
    </div>
    
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-blog h-100 shadow-sm">
                <img src="assets/img/cara bayar pakai qris.png" class="card-img-top" alt="QRIS">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge bg-primary badge-cat">Edukasi</span>
                    </div>
                    <h5 class="card-title fw-bold mb-3">Tips Cerdas Menggunakan QRIS</h5>
                    <p class="card-text text-muted flex-grow-1">Panduan praktis pembayaran non-tunai untuk mahasiswa agar transaksi lebih cepat dan aman...</p>
                    <div class="mt-3">
                        <a href="baca_artikel.php?id=1" class="btn btn-outline-primary w-100 rounded-pill fw-bold">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-blog h-100 shadow-sm">
                <img src="assets/img/cbp.png" class="card-img-top" alt="Cinta Rupiah">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge bg-warning text-dark badge-cat">Opini</span>
                    </div>
                    <h5 class="card-title fw-bold mb-3">Bangga Rupiah, Bela Negara</h5>
                    <p class="card-text text-muted flex-grow-1">Mengapa menjaga kedaulatan uang rupiah sama pentingnya dengan membela negara secara fisik?</p>
                    <div class="mt-3">
                        <a href="baca_artikel.php?id=3" class="btn btn-outline-warning text-dark w-100 rounded-pill fw-bold">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>