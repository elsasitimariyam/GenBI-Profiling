<?php 
// 1. Panggil Header & Navbar
include 'includes/header.php'; 
include 'includes/navbar.php'; 
?>

<link href="https://fonts.googleapis.com/css2?family=Gochi+Hand&display=swap" rel="stylesheet">

<style>
    /* ===============================
       STYLE UNTUK KARTU KONTAK
    ================================ */
    .hover-effect {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-effect:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.08) !important;
    }

    /* ===============================
       STYLE UNTUK MAP (SEPERTI GAMBAR)
    ================================ */
    :root {
        --theme-teal: #0f766e; /* Warna hijau tosca/teal seperti di gambar */
    }

    .map-card-container {
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        background-color: #ffffff;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        overflow: hidden;
    }

    .map-iframe {
        width: 100%;
        height: 100%;
        min-height: 400px;
        border: 0;
    }

    .map-details {
        padding: 2.5rem 2rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        height: 100%;
    }

    .info-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 1.5rem;
    }

    .info-icon {
        color: var(--theme-teal);
        font-size: 1.3rem;
        margin-right: 15px;
        margin-top: 2px;
    }

    .info-text h6 {
        font-weight: 700;
        font-size: 0.95rem;
        color: #1f2937;
        margin-bottom: 4px;
    }

    .info-text p {
        font-size: 0.85rem;
        color: #4b5563;
        margin-bottom: 0;
        line-height: 1.5;
    }

    .btn-rute {
        display: block;
        width: 100%;
        text-align: center;
        padding: 10px 0;
        border: 1px solid var(--theme-teal);
        color: var(--theme-teal);
        background-color: transparent;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.3s;
        margin-top: 10px;
    }

    .btn-rute:hover {
        background-color: var(--theme-teal);
        color: #ffffff;
    }

    .detail-lokasi-header {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }

    .detail-lokasi-badge {
        background-color: var(--theme-teal);
        color: white;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.8rem;
        margin-right: 12px;
    }

    .detail-lokasi-title {
        color: var(--theme-teal);
        font-weight: 700;
        font-size: 1.1rem;
        margin: 0;
    }
</style>

<section class="py-5" style="background-color: #f8faff;">
    <div class="container py-5">
        
        <div class="text-center mb-5">
            <p class="mb-0" style="
                font-family: 'Gochi Hand', cursive; 
                font-size: 1.5rem; 
                color: #555;
                letter-spacing: 0.5px;
            ">
                Ingin Tau Kami Lebih Dalam atau Penasaran tentang Beasiswa Bank Indonesia? 
            </p>
            
            <h2 class="display-2 mb-0 mt-2" style="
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

        <div class="row g-4 justify-content-center">
            
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 text-center rounded-4 hover-effect">
                    <div class="icon-box mx-auto mb-3" style="width:60px; height:60px; background:#fee2e2; color:var(--genbi-red, #ce3a3a); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:1.5rem;">
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                    <h5 class="fw-bold" style="color: var(--genbi-blue, #1e3a8a);">Email Resmi</h5>
                    <p class="text-muted small mb-0">
                        Punya tawaran kolaborasi atau kerja sama? Kirimkan pesan Anda ke:<br>
                        <strong>genbiuinbandung27@gmail.com</strong>
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 text-center rounded-4 hover-effect">
                    <div class="icon-box mx-auto mb-3" style="width:60px; height:60px; background:#f3f4f6; color:#333; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:1.5rem;">
                        <i class="bi bi-share-fill"></i> 
                    </div>
                    <h5 class="fw-bold" style="color: var(--genbi-blue, #1e3a8a);">Media Sosial</h5>
                    <p class="text-muted small mb-2">Ikuti keseruan kegiatan kami di:</p>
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

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 text-center rounded-4 hover-effect">
                    <div class="icon-box mx-auto mb-3" style="width:60px; height:60px; background:#e0f2fe; color:var(--genbi-blue, #1e3a8a); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:1.5rem;">
                        <i class="bi bi-question-circle-fill"></i>
                    </div>
                    <h5 class="fw-bold" style="color: var(--genbi-blue, #1e3a8a);">Pusat Bantuan</h5>
                    <p class="text-muted small mb-3">
                        Ada pertanyaan seputar syarat pendaftaran beasiswa?
                    </p>
                    <a href="index.php" class="btn btn-sm btn-outline-primary rounded-pill px-3">Tanya Chatbot</a>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="py-5 bg-white mb-5">
    <div class="container">
        
        <div class="detail-lokasi-header">
            <div class="detail-lokasi-badge"><i class="bi bi-geo-alt"></i></div>
            <h4 class="detail-lokasi-title">Detail Lokasi</h4>
        </div>

        <div class="map-card-container">
            <div class="row g-0">
                
                <div class="col-lg-7 col-md-6 border-end">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.676579621379!2d107.71616781525418!3d-6.929227569752834!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68dd263b655555%3A0x6b7724eb27a2754f!2sUIN%20Sunan%20Gunung%20Djati%20Bandung!5e0!3m2!1sen!2sid!4v1680000000000!5m2!1sen!2sid" 
                        class="map-iframe" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

                <div class="col-lg-5 col-md-6">
                    <div class="map-details">
                        
                        <div class="info-item">
                            <i class="bi bi-geo-alt-fill info-icon"></i>
                            <div class="info-text">
                                <h6>Sekretariat GenBI UIN Bandung</h6>
                                <p>Kampus 1 UIN Sunan Gunung Djati,<br>Jl. AH. Nasution No.105, Cipadung, Kec. Cibiru, Kota Bandung, Jawa Barat 40614</p>
                            </div>
                        </div>

                        <div class="info-item">
                            <i class="bi bi-clock info-icon"></i>
                            <div class="info-text">
                                <h6>Jam Operasional</h6>
                                <p>08.00 - 16.00 WIB</p>
                            </div>
                        </div>

                        <div class="info-item">
                            <i class="bi bi-telephone-fill info-icon" style="transform: rotate(15deg);"></i>
                            <div class="info-text">
                                <h6>Telepon</h6>
                                <p>+62 812-3456-7890</p>
                            </div>
                        </div>

                        <a href="https://maps.google.com/?q=UIN+Sunan+Gunung+Djati+Bandung" target="_blank" class="btn-rute mt-auto">
                            Lihat Rute
                        </a>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

<?php 
// 2. Panggil Footer
include 'includes/footer.php'; 
?>