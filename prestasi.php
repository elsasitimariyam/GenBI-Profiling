<?php include 'includes/header.php'; include 'includes/navbar.php'; ?>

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

    .badge-cat {
        font-size: 0.75rem;
        padding: 6px 14px;
        border-radius: 20px;
    }
</style>

<div class="container py-5">

    <!-- HEADER -->
    <div class="text-center mb-5">
        <h2 class="fw-bold display-5" style="color: var(--genbi-blue);">
            Hall of Fame <span class="text-warning">(Prestasi GenBI UIN Bandung)</span>
        </h2>
        <p class="text-muted col-lg-8 mx-auto">
            Capaian individu dan kolektif yang mengharumkan nama GenBI UIN Bandung
            di tingkat kampus, regional, nasional, hingga internasional.
        </p>
    </div>

    <!-- GRID PRESTASI -->
    <div class="row g-4">

        <!-- Prestasi 1 -->
        <div class="col-md-4">
            <div class="card card-prestasi h-100 shadow-sm">
                <img src="assets/img/Prestasi Yuda Saputra.jpg" class="card-img-top" alt="Juara 3 National Debate">
                <div class="card-body p-4 d-flex flex-column">
                    <span class="badge bg-primary badge-cat mb-2">Nasional</span>
                    <h5 class="fw-bold mb-2">Juara 3 National Debate Competition</h5>
                    <p class="text-muted small mb-2">Yuda Saputra — Ilmu Hukum</p>
                    <p class="text-muted flex-grow-1 mb-0">
                        Juara 3 ALSA Juridische Week 2025, kompetisi debat nasional.
                    </p>
                </div>
            </div>
        </div>

        <!-- Prestasi 2 -->
        <div class="col-md-4">
            <div class="card card-prestasi h-100 shadow-sm">
                <img src="assets/img/Prestasi Muhamad Zakariya.jpg" class="card-img-top" alt="Juara 1 Business Pitch Deck">
                <div class="card-body p-4 d-flex flex-column">
                    <span class="badge bg-success badge-cat mb-2">Provinsi</span>
                    <h5 class="fw-bold mb-2">Juara 1 Business Pitch Deck</h5>
                    <p class="text-muted small mb-2">Muhamad Zakariya — Ilmu Komunikasi Jurnalistik</p>
                    <p class="text-muted flex-grow-1 mb-0">
                        Presentasi bisnis terbaik di tingkat provinsi.
                    </p>
                </div>
            </div>
        </div>

        <!-- Prestasi 3 -->
        <div class="col-md-4">
            <div class="card card-prestasi h-100 shadow-sm">
                <img src="assets/img/Prestasi Aulia Evawani Larissa.png" class="card-img-top" alt="Field Facilitator International">
                <div class="card-body p-4 d-flex flex-column">
                    <span class="badge bg-info text-dark badge-cat mb-2">Internasional</span>
                    <h5 class="fw-bold mb-2">Fully Funded Field Facilitator</h5>
                    <p class="text-muted small mb-2">Aulia Evawani Larissa — KOM</p>
                    <p class="text-muted flex-grow-1 mb-0">
                        Kontribusi sebagai fasilitator di program internasional Youth Goals.
                    </p>
                </div>
            </div>
        </div>

        <!-- Prestasi 4 -->
        <div class="col-md-4">
            <div class="card card-prestasi h-100 shadow-sm">
                <img src="assets/img/Prestasi Aulia Juhara.jpg" class="card-img-top" alt="Public Speaking">
                <div class="card-body p-4 d-flex flex-column">
                    <span class="badge bg-warning text-dark badge-cat mb-2">Internasional</span>
                    <h5 class="fw-bold mb-2">Multi-Award Public Speaking</h5>
                    <p class="text-muted small mb-2">Aulia Putri Juhara — Bahasa & Sastra Arab</p>
                    <p class="text-muted flex-grow-1 mb-0">
                        Raihan penghargaan nasional & internasional di bidang public speaking.
                    </p>
                </div>
            </div>
        </div>

        <!-- Prestasi 5 -->
        <div class="col-md-4">
            <div class="card card-prestasi h-100 shadow-sm">
                <img src="assets/img/Prestasi MIa Maulidina.jpeg" class="card-img-top" alt="GenBI Got Talent">
                <div class="card-body p-4 d-flex flex-column">
                    <span class="badge bg-success badge-cat mb-2">Provinsi</span>
                    <h5 class="fw-bold mb-2">Juara 2 GenBI Got Talent</h5>
                    <p class="text-muted small mb-2">Mia Maulidina — KPI</p>
                    <p class="text-muted flex-grow-1 mb-0">
                        Runner-up kompetisi talenta internal GenBI.
                    </p>
                </div>
            </div>
        </div>

        <!-- Prestasi 6 -->
        <div class="col-md-4">
            <div class="card card-prestasi h-100 shadow-sm">
                <img src="assets/img/Prestasi fitri annisa.JPG" class="card-img-top" alt="Brand Ambassador">
                <div class="card-body p-4 d-flex flex-column">
                    <span class="badge bg-secondary badge-cat mb-2">Kampus</span>
                    <h5 class="fw-bold mb-2">Brand Ambassador Jurusan</h5>
                    <p class="text-muted small mb-2">Fitri Annisa — Administrasi Publik</p>
                    <p class="text-muted flex-grow-1 mb-0">
                        Brand Ambassador Jurusan Administrasi Publik periode 2025–2026.
                    </p>
                </div>
            </div>
        </div>

        <!-- Prestasi : Best Supporter GenBI Got Talent -->
<div class="col-md-4">
    <div class="card card-prestasi h-100 shadow-sm">
        <img src="assets/img/yf1.jpeg" 
             class="card-img-top" 
             alt="Best Supporter GenBI Got Talent">

        <div class="card-body p-4 d-flex flex-column">

            <span class="badge bg-success badge-cat mb-2">Provinsi</span>

            <h5 class="fw-bold mb-2">Best Supporter GenBI Got Talent</h5>

            <p class="text-muted small mb-2">
                GenBI UIN Bandung
            </p>

            <p class="text-muted flex-grow-1 mb-0">
                Terpilih sebagai <strong>Best Supporter</strong> pada ajang
                GenBI Jabar Youth Fest & GenBI Got Talent berkat kekompakan,
                antusiasme, dan dukungan penuh selama kegiatan berlangsung.
            </p>

        </div>
    </div>
</div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
