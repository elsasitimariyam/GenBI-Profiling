<?php include 'includes/header.php'; include 'includes/navbar.php'; ?>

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

    /* Tambahan agar tinggi judul konsisten (Opsional) */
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

        <div class="col-md-4">
            <div class="card card-blog h-100 shadow-sm">
                <img src="assets/img/raker.jpg" class="card-img-top" alt="Rapat Kerja">
                <div class="card-body p-4 d-flex flex-column"> 
                    <div class="mb-2">
                        <span class="badge bg-primary badge-cat">Internal</span>
                    </div>

                    <h5 class="fw-bold mb-3">
                        Rapat Kerja 2026: Menyatukan Potensi, Menggerakkan Aksi Demi Terwujudnya GenBI Unggul dan Berprestasi
                    </h5>

                    <a href="detail-dokumentasi.php?id=raker"
                       class="btn btn-outline-primary w-100 rounded-pill fw-bold mt-auto"> 
                        Lihat Dokumentasi
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-blog h-100 shadow-sm">
                <img src="assets/img/gencarr.jpeg" class="card-img-top" alt="Career Path">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge bg-success badge-cat">Edukasi</span>
                    </div>

                    <h5 class="fw-bold mb-3">
                        GenBI Career Path: Strategi Terbaik Memasuki Dunia Kerja
                    </h5>

                    <a href="detail-dokumentasi.php?id=career-path"
                       class="btn btn-outline-success w-100 rounded-pill fw-bold mt-auto">
                        Lihat Dokumentasi
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-blog h-100 shadow-sm">
                <img src="assets/img/youthfest.jpeg" class="card-img-top" alt="Youthfest">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge bg-warning text-dark badge-cat">Event</span>
                    </div>

                    <h5 class="fw-bold mb-3">
                        GenBI Youthfest 2025: Festival Kreativitas
                    </h5>

                    <a href="detail-dokumentasi.php?id=youthfest"
                       class="btn btn-outline-warning text-dark w-100 rounded-pill fw-bold mt-auto">
                        Lihat Dokumentasi
                    </a>
                </div>
            </div>
        </div>

    </div> </div> 
    
    <?php include 'includes/footer.php'; ?>