<?php 
// 1. Panggil Header & Navbar
include 'includes/header.php'; 
include 'includes/navbar.php'; 
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    .gallery-card { overflow: hidden; position: relative; cursor: pointer; }
    .gallery-card img { transition: transform 0.5s ease; width: 100%; height: 100%; object-fit: cover; }
    .gallery-card:hover img { transform: scale(1.1); }
    .gallery-overlay {
        background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
        opacity: 0; transition: opacity 0.3s ease;
    }
    .gallery-card:hover .gallery-overlay { opacity: 1; }
    
    /* Efek hover untuk angka statistik */
    .hover-scale {
        transition: transform 0.3s ease;
        display: block;
    }
    .hover-scale:hover {
        transform: scale(1.05);
    }
    /* Pastikan warna teks tetap bagus saat jadi link */
    a .text-muted { transition: color 0.3s; }
    a:hover .text-muted { color: var(--genbi-blue) !important; }

    .artikel-card {
    border-radius: 20px;
    overflow: hidden;
    transition: all .3s ease;
}

.artikel-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,.1);
}

.artikel-img-wrapper {
    height: 220px;
    overflow: hidden;
}

.artikel-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .6s ease;
}

.artikel-card:hover .artikel-img {
    transform: scale(1.05);
}

.accordion-button:not(.collapsed) {
        background-color: #f8faff;
        color: var(--genbi-blue);
        box-shadow: none;
    }
    .accordion-item {
        border: 1px solid #eee !important;
        margin-bottom: 15px;
        border-radius: 12px !important;
    }
    .accordion-button {
        border-radius: 12px !important;
    }
</style>

<header class="hero-section position-relative text-center overflow-hidden"
        style="color: white; height: 100vh;">

    <!-- VIDEO CAROUSEL -->
    <div id="heroCarousel"
         class="carousel slide carousel-fade position-absolute top-0 start-0 w-100 h-100"
         data-bs-ride="carousel"
         data-bs-interval="7000"
         style="z-index: -2;">

        <script>
document.addEventListener("DOMContentLoaded", function () {

    // === GALERI FOTO AUTO SLIDE ===
    const galleryEl = document.getElementById('galleryCarousel');
    if (galleryEl) {
        new bootstrap.Carousel(galleryEl, {
            interval: 5000,
            ride: 'carousel',
            pause: false,
            wrap: true,
            touch: true
        });
    }

    // === HERO VIDEO CAROUSEL ===
    const heroCarousel = document.getElementById('heroCarousel');
    const videos = document.querySelectorAll('.hero-video');

    function pauseAllVideos() {
        videos.forEach(video => {
            video.pause();
            video.currentTime = 0;
        });
    }

    if (heroCarousel) {
        heroCarousel.addEventListener('slide.bs.carousel', pauseAllVideos);

        heroCarousel.addEventListener('slid.bs.carousel', function (event) {
            const activeVideo = event.relatedTarget.querySelector('video');
            if (activeVideo) activeVideo.play();
        });

        const firstVideo = document.querySelector('.carousel-item.active video');
        if (firstVideo) firstVideo.play();
    }

});
</script>


        <div class="carousel-inner h-100">

            <!-- VIDEO 1 -->
            <div class="carousel-item active h-100">
                <video class="hero-video w-100 h-100"
                       muted playsinline preload="auto"
                       style="object-fit: cover;">
                    <source src="assets/video/raker.mp4" type="video/mp4">
                </video>
            </div>

            <!-- VIDEO 2 -->
            <div class="carousel-item h-100">
                <video class="hero-video w-100 h-100"
                       muted playsinline preload="auto"
                       style="object-fit: cover;">
                    <source src="assets/video/youthfest.mp4" type="video/mp4">
                </video>
            </div>

            <!-- VIDEO 3 -->
            <div class="carousel-item h-100">
                <video class="hero-video w-100 h-100"
                       muted playsinline preload="auto"
                       style="object-fit: cover;">
                    <source src="assets/video/semua.mp4" type="video/mp4">
                </video>
            </div>

        </div>
    </div>

    <!-- Overlay cinematic -->
    <div class="position-absolute top-0 start-0 w-100 h-100"
         style="background: linear-gradient(rgba(11,31,69,.75), rgba(11,31,69,.85));
                z-index: -1;">
    </div>

    <!-- HERO CONTENT -->
    <div class="container position-relative d-flex flex-column justify-content-center align-items-center h-100">
        <h1 class="display-2 fw-bold mb-3">
            Energi untuk <span class="text-gold">Negeri</span>
        </h1>

        <p class="lead mb-4 mx-auto opacity-75"
           style="max-width: 700px; color: #e2e8f0;">
            Komunitas Mahasiswa Penerima Beasiswa Bank Indonesia yang siap
            menjadi Front Liner, Agent of Change, dan Future Leader.
        </p>
    </div>

</header>


<section class="container" style="margin-top: -60px; position: relative; z-index: 10;">
    <div class="card border-0 shadow-lg rounded-4 p-4 bg-white">
        <div class="row text-center align-items-center">

            <!-- ANGGOTA AKTIF -->
            <div class="col-md-4 mb-3 mb-md-0 border-end border-light">
                <div class="hover-scale py-2">
                    <h1 class="fw-bold display-4 mb-0" style="color: var(--genbi-blue);">75</h1>
                    <p class="text-muted text-uppercase small fw-bold mb-0">
                        Anggota Aktif
                    </p>
                </div>
            </div>

            <!-- PROGRAM KERJA -->
            <div class="col-md-4 mb-3 mb-md-0 border-end border-light">
                <div class="hover-scale py-2">
                    <h1 class="fw-bold display-4 mb-0" style="color: var(--genbi-blue);">22</h1>
                    <p class="text-muted text-uppercase small fw-bold mb-0">
                        Program Kerja
                    </p>
                </div>
            </div>

            <!-- PRESTASI -->
            <div class="col-md-4">
                <div class="hover-scale py-2">
                    <h1 class="fw-bold display-4 mb-0" style="color: var(--genbi-blue);">10+</h1>
                    <p class="text-muted text-uppercase small fw-bold mb-0">
                        Prestasi
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


<section id="tentang" class="py-5">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4">
                <img src="assets/img/fotobersama.JPG" class="img-fluid rounded-4 shadow-lg" alt="Tentang GenBI">
            </div>
            <div class="col-md-6">
                <h4 class="text-gold fw-bold text-uppercase mb-2">Siapa Kami?</h4>
                <h2 class="fw-bold mb-4" style="color: var(--genbi-blue);">Generasi Baru Indonesia</h2>
                <p class="text-secondary lh-lg">
                    GenBI adalah wadah bagi penerima beasiswa Bank Indonesia untuk mengasah kepemimpinan dan kepekaan sosial. Kami bukan sekadar penerima dana pendidikan, tetapi mitra strategis Bank Indonesia.
                </p>
                <div class="d-flex gap-3 mt-4">
                    <a href="profil.php" class="btn btn-outline-primary rounded-pill px-4">Baca Visi Misi <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">

        <!-- HEADER SECTION -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
            <div>
                <h2 class="fw-bold mb-1">
                    <span class="text-primary">GenBI</span>
                    <span class="text-danger">Menulis</span>
                </h2>
                <p class="text-muted mb-0">
                    Kabar terbaru, opini, dan dokumentasi kegiatan kami.
                </p>
            </div>
            <a href="artikel.php" class="fw-semibold text-primary text-decoration-none">
                Lihat Semua →
            </a>
        </div>

        <!-- DATA ARTIKEL -->
        <?php
$artikel = [
    [
        "kategori" => "Edukasi",
        "warna" => "primary",
        "judul" => "Tips Menggunakan QRIS",
        "gambar" => "cara bayar pakai qris.png"
    ],
    [
        "kategori" => "Opini",
        "warna" => "danger",
        "judul" => "Cinta Bangga Rupiah",
        "gambar" => "cbp.png"
    ]
];
?>

        <!-- CARD ARTIKEL -->
        <div class="row g-4">
            <?php foreach($artikel as $item): ?>
            <div class="col-md-4">
                <div class="card artikel-card h-100 border-0 shadow-sm">

                    <!-- FOTO -->
                    <div class="artikel-img-wrapper">
                        <img src="assets/img/<?php echo rawurlencode($item['gambar']); ?>"
                             alt="<?php echo $item['judul']; ?>"
                             class="artikel-img"
                             loading="lazy"
                             onerror="this.src='https://via.placeholder.com/600x400?text=GenBI+Article'">
                    </div>

                    <div class="card-body">
                        <span class="badge bg-<?php echo $item['warna']; ?>-subtle text-<?php echo $item['warna']; ?> mb-2">
                            <?php echo $item['kategori']; ?>
                        </span>

                        <h5 class="fw-bold">
                            <?php echo $item['judul']; ?>
                        </h5>

                        <a href="#" class="text-danger fw-semibold text-decoration-none">
                            Baca Selengkapnya →
                        </a>
                    </div>

                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold" style="color: var(--genbi-blue);">
                    Dokumentasi <span class="text-gold">Kegiatan</span>
                </h2>
                <p class="text-muted mb-0">Momen seru kebersamaan GenBI.</p>
            </div>
            <a href="dokumentasi.php" class="btn btn-outline-primary rounded-pill px-4">
                Lihat Dokumentasi <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <!-- ROW UTAMA -->
        <div class="row g-3">

            <!-- SLIDER FOTO BESAR -->
            <div class="col-md-6">
                <div id="galleryCarousel"
                class="carousel slide h-100"
                data-bs-ride="carousel"
                data-bs-interval="5000"
                data-bs-pause="false">


                    <div class="carousel-inner rounded-4 shadow-sm h-100">

                        <div class="carousel-item active">
                            <div class="gallery-card" style="height: 400px;">
                                <img src="assets/img/youthfest.jpeg" class="w-100 h-100" alt="Youth Fest 2025">
                                <div class="card-img-overlay gallery-overlay d-flex align-items-end p-4">
                                    <div class="text-white">
                                        <h4 class="fw-bold mb-0">Youth Fest 2025</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="gallery-card" style="height: 400px;">
                                <img src="assets/img/raker.jpg" class="w-100 h-100" alt="Rapat Kerja">
                                <div class="card-img-overlay gallery-overlay d-flex align-items-end p-4">
                                    <div class="text-white">
                                        <h4 class="fw-bold mb-0">Rapat Kerja</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="gallery-card" style="height: 400px;">
                                <img src="assets/img/yf1.jpeg" class="w-100 h-100" alt="Youth Fest 2025">
                                <div class="card-img-overlay gallery-overlay d-flex align-items-end p-4">
                                    <div class="text-white">
                                        <h4 class="fw-bold mb-0">Youth Fest 2025</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>

                </div>
            </div>

            <!-- GALERI KECIL -->
            <div class="col-md-6">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="gallery-card rounded-4 shadow-sm" style="height:190px;">
                            <img src="assets/img/youthfest.jpeg">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="gallery-card rounded-4 shadow-sm" style="height:190px;">
                            <img src="assets/img/raker.JPG">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="gallery-card rounded-4 shadow-sm" style="height:190px;">
                            <img src="assets/img/gencar1.jpg">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="gallery-card rounded-4 shadow-sm" style="height:190px;">
                            <img src="assets/img/yf.jpeg">
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color: var(--genbi-blue);">Pertanyaan <span class="text-gold">Umum</span></h2>
            <p class="text-muted">Segala hal yang perlu kamu ketahui tentang GenBI dan Beasiswa Bank Indonesia.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="accordion accordion-flush shadow-sm rounded-4 overflow-hidden" id="faqGenBI">
                    
                    <div class="accordion-item border mb-2 rounded-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Apa sih GenBI itu?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqGenBI">
                            <div class="accordion-body text-secondary">
                                <strong>GenBI (Generasi Baru Indonesia)</strong> adalah komunitas bagi para mahasiswa penerima beasiswa Bank Indonesia. GenBI tidak hanya menerima bantuan dana pendidikan, tetapi juga mendapatkan pembinaan karakter, kepemimpinan, dan keterlibatan dalam berbagai kegiatan sosial, edukasi, serta kampanye cinta rupiah dan literasi keuangan.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border mb-2 rounded-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Apa saja persyaratan Beasiswa Bank Indonesia?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqGenBI">
    <div class="accordion-body text-secondary">
        Berikut kriteria penerima Beasiswa S1 Reguler Bank Indonesia:
        <ul class="mt-2">
            <li>Mahasiswa aktif program S1 (tidak dalam status cuti akademik).</li>
            <li>Telah menyelesaikan minimal 40 SKS atau berada di semester 3.</li>
            <li>IPK minimal 3,00 (skala 4,00).</li>
            <li>Maksimal berusia tidak lebih dari 23 tahun atau belum berusia 24 tahun saat ditetapkan sebagai penerima.</li>
            <li>Tidak memiliki hubungan keluarga yang terafiliasi dengan Bank Indonesia.</li>
            <li>Diutamakan berasal dari latar belakang ekonomi keluarga kurang mampu (pra sejahtera).</li>
            <li>Membuat resume pribadi dan motivation letter dalam bahasa Indonesia.</li>
            <li>Menyertakan 1 surat rekomendasi (akademik atau nonakademik).</li>
            <li>Tidak sedang menerima beasiswa dan/atau berada dalam status ikatan dinas dari lembaga lain.</li>
            <li>Memiliki pengalaman kegiatan sosial yang berdampak bagi masyarakat.</li>
            <li>Bersedia berperan aktif dalam kegiatan GenBI dan program Bank Indonesia.</li>
        </ul>
    </div>
</div>


                    <div class="accordion-item border mb-2 rounded-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Apa keuntungan menjadi anggota GenBI?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqGenBI">
    <div class="accordion-body text-secondary">
        Menjadi anggota GenBI memberikan banyak manfaat, antara lain:
        <ul class="mt-3">
            <li>Mendapatkan bantuan dana pendidikan dari Bank Indonesia.</li>
            <li>Mengikuti pelatihan dan pembinaan <i>soft skills</i> seperti kepemimpinan, komunikasi, dan public speaking.</li>
            <li>Memperluas jaringan relasi nasional antar penerima Beasiswa Bank Indonesia.</li>
            <li>Berpartisipasi dalam kegiatan sosial, edukasi literasi keuangan, dan kampanye Cinta Rupiah.</li>
            <li>Mengembangkan pengalaman mengelola program kerja dan kegiatan organisasi.</li>
        </ul>
        GenBI bukan hanya tentang beasiswa, tetapi tentang pembentukan karakter dan kontribusi nyata untuk negeri.
    </div>
</div>


                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5" style="background-color: #f8faff;">
<div class="text-center mb-5">
<div class="container py-5">
    <div class="text-center">
        <p class="mb-0" style="
            font-family: 'Gochi Hand', cursive; 
            font-size: 1.5rem; 
            color: #555;
            letter-spacing: 0.5px;
        ">
            Ingin Tau Kami Lebih Dalam atau Penasaran tentang Beasiswa Bank Indonesia? 
            <span style="color: #f0932b;"></span>
        </p>
        
        <h2 class="display-2 mb-0" style="
            font-family: 'Gochi Hand', cursive; 
            font-weight: 400;
            display: inline-block;
            position: relative;
            padding-bottom: 20px;
        ">
            <span style="color: #1e3a8a;">Let's</span> 
            <span style="color: #ce3a3a; position: relative;">Connect!
                <svg class="position-absolute start-0" style="bottom: -10px; width: 110%; left: -5% !important;" height="20" viewBox="0 0 100 20" preserveAspectRatio="none">
                    <path d="M5 5C30 2 70 8 95 3" stroke="#ce3a3a" stroke-width="2.5" fill="transparent" stroke-linecap="round"/>
                    <path d="M8 10C35 7 75 13 92 8" stroke="#ce3a3a" stroke-width="2" fill="transparent" stroke-linecap="round"/>
                    <path d="M12 15C40 12 80 18 88 14" stroke="#ce3a3a" stroke-width="1.5" fill="transparent" stroke-linecap="round"/>
                </svg>
            </span>
        </h2>
        
        <p class="mt-3" style="
            font-family: 'Gochi Hand', cursive; 
            font-size: 1.8rem;
            color: #444;
        ">
            Terhubung Langsung Bersama GenBI.
        </p>
    </div>
</div>
        <div class="row g-4 justify-content-center">
            
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 text-center rounded-4 hover-effect">
                    <div class="icon-box mx-auto mb-3" style="width:60px; height:60px; background:#e0f2fe; color:var(--genbi-blue); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:1.5rem;">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <h5 class="fw-bold" style="color: var(--genbi-blue);">Alamat</h5>
                    <p class="text-muted small mb-0">
                        UIN Sunan Gunung Djati Bandung<br>Jl. AH. Nasution No.105, Cipadung Wetan, Kec. Cibiru, Kota Bandung, Jawa Barat 40614
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 text-center rounded-4 hover-effect">
                    <div class="icon-box mx-auto mb-3" style="width:60px; height:60px; background:#fee2e2; color:var(--genbi-red); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:1.5rem;">
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                    <h5 class="fw-bold" style="color: var(--genbi-blue);">Email & Telepon</h5>
                    <p class="text-muted small mb-0">
                        genbiuinbandung27@gmail.com<br>+62 812-3456-7890
                    </p>
                </div>
            </div>

            <div class="col-md-4">
    <div class="card h-100 border-0 shadow-sm p-4 text-center rounded-4 hover-effect">
        <div class="icon-box mx-auto mb-3" style="width:60px; height:60px; background:#f3f4f6; color:#333; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:1.5rem;">
            <i class="bi bi-share"></i> </div>
        <h5 class="fw-bold" style="color: var(--genbi-blue);">Media Sosial</h5>
        <div class="d-flex justify-content-center gap-2 mt-2">
            <a href="https://instagram.com/genbi_uinbdg" target="_blank" class="btn btn-sm btn-outline-danger rounded-circle">
                <i class="bi bi-instagram"></i>
            </a>
            
            <a href="https://tiktok.com/@genbi_uinbdg" target="_blank" class="btn btn-sm btn-outline-dark rounded-circle">
                <i class="bi bi-tiktok"></i>
            </a>
            
            <a href="https://youtube.com/c/GENBIUINBANDUNG" target="_blank" class="btn btn-sm btn-outline-primary rounded-circle">
                <i class="bi bi-youtube"></i>
            </a>

            <a href="https://linkedin.com/in/GenBIUINBandung" target="_blank" class="btn btn-sm btn-outline-info rounded-circle">
                <i class="bi bi-linkedin"></i>
            </a>
        </div>
    </div>
</div>

        </div>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const carousel = document.getElementById('heroCarousel');
    const videos = document.querySelectorAll('.hero-video');

    function pauseAllVideos() {
        videos.forEach(video => {
            video.pause();
            video.currentTime = 0;
        });
    }

    carousel.addEventListener('slide.bs.carousel', function () {
        pauseAllVideos();
    });

    carousel.addEventListener('slid.bs.carousel', function (event) {
        const activeVideo = event.relatedTarget.querySelector('video');
        if (activeVideo) {
            activeVideo.play();
        }
    });

    // Play first video
    const firstVideo = document.querySelector('.carousel-item.active video');
    if (firstVideo) {
        firstVideo.play();
    }
});
</script>

<?php 
// 2. Panggil Footer
include 'includes/footer.php'; 
?>