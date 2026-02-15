<?php 
include 'includes/header.php'; 
include 'includes/navbar.php'; 
?>

<style>
/* ===============================
   HUBUNGI KAMI – FINAL CLEAN
================================ */

/* Section */
.contact-final {
    padding: 80px 0;
}

/* Judul */
.contact-title h2 {
    font-weight: 800;
    color: var(--genbi-blue);
}
.contact-title p {
    max-width: 600px;
    margin: auto;
    color: #666;
}

/* Info Ringkas */
.contact-info i {
    font-size: 1.8rem;
}
.contact-info p {
    font-size: 0.9rem;
    margin-bottom: 0;
    color: #555;
}

/* Map */
.map-wrapper {
    position: relative;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 20px 45px rgba(0,0,0,0.15);
}
.map-wrapper iframe {
    width: 100%;
    height: 450px;
    border: 0;
}

/* Overlay */
.map-overlay {
    position: absolute;
    bottom: 25px;
    left: 25px;
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(8px);
    padding: 22px 26px;
    border-radius: 18px;
    max-width: 340px;
}
.map-overlay h6 {
    font-weight: 700;
    color: var(--genbi-blue);
}
.map-overlay p {
    font-size: 0.85rem;
    color: #555;
}
</style>

<div class="contact-final">
    <div class="container">

        <!-- ===== JUDUL ===== -->
        <div class="text-center contact-title mb-5">
            <h2>Kontak & Lokasi <span class="text-danger">GenBI</span></h2>
            <p>
                Informasi resmi untuk menghubungi GenBI UIN Sunan Gunung Djati Bandung
                serta lokasi sekretariat kami.
            </p>
        </div>

        <!-- ===== INFO RINGKAS ===== -->
        <div class="row text-center contact-info mb-5">
            <div class="col-md-4 mb-3">
                <i class="bi bi-geo-alt-fill text-danger"></i>
                <p class="mt-2">
                    UIN Sunan Gunung Djati Bandung<br>
                    Jl. AH. Nasution No.105, Cipadung
                </p>
            </div>
            <div class="col-md-4 mb-3">
                <i class="bi bi-envelope-fill text-primary"></i>
                <p class="mt-2">
                    genbiuinbandung27@gmail.com<br>
                    +62 812-3456-7890
                </p>
            </div>
            <div class="col-md-4 mb-3">
                <i class="bi bi-share-fill text-warning"></i>
                <p class="mt-2">
                    Instagram, TikTok, YouTube<br>
                    @genbi_uinbdg
                </p>
            </div>
        </div>

        <!-- ===== MAP (HERO) ===== -->
        <div class="map-wrapper">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.672323067858!2d107.71457897457723!3d-6.929112993070653!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68c2d107f918ed%3A0xc6a828690947762!2sUIN%20Sunan%20Gunung%20Djati%20Bandung!5e0!3m2!1sid!2sid!4v1700000000000"
                loading="lazy"
                allowfullscreen>
            </iframe>

            <!-- Overlay -->
            <div class="map-overlay">
                <h6>GenBI UIN Bandung</h6>
                <p>
                    Kampus 1 UIN Sunan Gunung Djati Bandung<br>
                    Jl. AH. Nasution No.105, Cipadung
                </p>
                <a href="https://www.google.com/maps/search/?api=1&query=UIN+Sunan+Gunung+Djati+Bandung"
                   target="_blank"
                   class="btn btn-danger btn-sm rounded-pill px-3">
                    <i class="bi bi-map me-1"></i> Buka Google Maps
                </a>
            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
