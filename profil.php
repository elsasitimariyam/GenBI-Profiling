<?php 
include 'includes/header.php'; 
include 'includes/navbar.php'; 
include 'koneksi.php'; // Hubungkan ke database

// --- FITUR DINAMIS MULTI PERIODE ---
$periode_aktif = isset($_GET['periode']) ? mysqli_real_escape_string($koneksi, $_GET['periode']) : '2025-2026'; 

// 1. Ambil data pengurus EX-OFF khusus untuk periode aktif
$query_exoff = mysqli_query($koneksi, "SELECT * FROM pengurus WHERE departemen_id = 'EX-OFF' AND periode = '$periode_aktif'");
$exoff = [];
while($row = mysqli_fetch_assoc($query_exoff)) {
    $exoff[$row['jabatan']] = $row;
}

// --- FUNGSI OTOMATIS PATH FOTO (EX-OFF & DEPARTEMEN) ---
function getFotoPath($periode, $dept_id, $nama_foto) {
    if ($periode == '2024-2025') {
        return "assets/img/" . $periode . "/" . rawurlencode($nama_foto);
    } else {
        return "assets/img/" . $periode . "/" . $dept_id . "(" . $periode . ")/" . rawurlencode($nama_foto);
    }
}
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    :root {
        --genbi-blue: #213D89; 
        --genbi-red: #dc3545;
        --genbi-gold: #ffc107;
        --genbi-dark-blue: #152759;
        --bg-light: #f8fafc;
    }
    
    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: var(--bg-light);
    }

    .page-header {
        background: linear-gradient(rgba(33, 61, 137, 0.85), rgba(11, 31, 69, 0.95)), url('assets/img/fotobersama.JPG');
        background-size: cover;
        background-position: center;
        background-attachment: fixed; 
        padding: 130px 0 70px; 
        color: white;
        clip-path: polygon(0 0, 100% 0, 100% 92%, 0 100%); 
    }

    .page-header h1 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 800;
        letter-spacing: -1.5px;
        text-transform: uppercase; 
    }

    .page-header p {
        font-size: 1.1rem;
        letter-spacing: 0.5px;
    }

    .video-wrapper {
        position: relative;
        padding: 10px;
    }
    .video-wrapper::before {
        content: '';
        position: absolute;
        top: -15px; left: -15px; right: 25px; bottom: 25px;
        background: var(--genbi-gold);
        border-radius: 24px;
        z-index: -1;
    }
    
    .hero-container {
        padding: 10px 0 0px; /* Padding atas dikurangi agar makin rapet */
    }

    .hero-title-main {
        font-size: 3.5rem; 
        font-weight: 800;
        letter-spacing: -1px;
    }

    .exec-card {
        background: white;
        border-radius: 24px;
        padding: 25px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        border-top: 6px solid var(--genbi-dark-blue);
        height: 100%;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .exec-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 40px rgba(33, 61, 137, 0.15);
    }

    .exec-img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%; 
        margin-bottom: 20px;
        background: #f8f9fa;
        border: 4px solid #fff;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }
    .exec-card:hover .exec-img {
        transform: scale(1.05);
    }

    /* --- DEPARTEMEN BOX: FLEXBOX LAYOUT (BARU) --- */
    .dept-box {
        display: flex; /* Flexbox untuk membagi area jadi kiri dan kanan */
        align-items: center; /* Konten sejajar secara vertikal */
        background: #fff;
        height: 240px; /* Tingginya disamaratakan */
        border-radius: 24px;
        overflow: hidden;
        margin-bottom: 25px;
        cursor: pointer;
        box-shadow: 0 10px 30px rgba(0,0,0,0.06);
        transition: all 0.4s ease;
        border: 1px solid #f1f5f9;
    }
    .dept-box:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(33, 61, 137, 0.15);
    }

    /* Kolom Teks di Kiri */
    .dept-teks {
        flex: 1; /* Mengambil sisa ruang */
        padding: 30px 20px 30px 40px;
        z-index: 2;
    }

    /* Kolom Foto di Kanan */
    .dept-foto {
        flex: 1.2; /* Diberi ruang sedikit lebih besar */
        height: 100%;
        position: relative;
    }
    .dept-foto img {
        width: 100%; 
        height: 100%;
        object-fit: cover; /* Biar gambar proporsional memenuhi ruang */
        object-position: center;
        transition: transform 0.7s ease;
    }
    .dept-box:hover .dept-foto img { 
        transform: scale(1.08); 
    }

    /* Efek Gradasi Lembut antara Teks dan Gambar */
    .dept-foto::before {
        content: '';
        position: absolute;
        top: 0; left: 0; bottom: 0; width: 80px;
        background: linear-gradient(to right, #fff, transparent);
        z-index: 1;
    }

    .btn-selengkapnya {
        display: inline-flex;
        margin-top: 15px;
        font-weight: 700;
        font-size: 0.9rem;
        background: #f8f9fa;
        color: var(--genbi-blue);
        padding: 10px 24px;
        border-radius: 50px;
        border: 1px solid #e2e8f0;
        transition: 0.3s;
    }
    .dept-box:hover .btn-selengkapnya {
        background: var(--genbi-gold);
        color: var(--genbi-dark-blue);
        border-color: var(--genbi-gold);
    }

    .proker-tag {
        font-size: 0.85rem;
        background: rgba(33, 61, 137, 0.08);
        padding: 8px 16px;
        border-radius: 50px;
        margin: 5px;
        display: inline-flex;
        align-items: center;
        color: var(--genbi-blue);
        font-weight: 700;
        border: 1px solid rgba(33, 61, 137, 0.1);
        transition: 0.3s ease;
    }
    .proker-tag:hover {
        background: var(--genbi-blue);
        color: white;
    }

    .member-profile-card {
        background: #fff;
        border-radius: 20px;
        padding: 15px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.03);
        border: 1px solid #f1f5f9;
        height: 100%;
        transition: transform 0.3s ease;
    }
    .member-profile-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }
    .profile-img {
        width: 100%;
        height: 140px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 12px;
    }

    .period-toggle .btn {
        transition: all 0.3s ease;
    }
    .period-toggle .btn-danger {
        box-shadow: 0 8px 20px rgba(220, 53, 69, 0.3);
    }
</style>

<div class="page-header text-center">
    <div class="container" data-aos="zoom-in" data-aos-duration="1000">
        <h1 class="display-3 fw-bold mb-3">Tentang GenBI</h1>
        <p class="lead opacity-75 fw-medium">Mengenal lebih dekat ekosistem Generasi Baru Indonesia</p>
    </div>
</div>

<div class="container pt-5 pb-1" style="margin-top: -30px;">
    <div class="row align-items-center mb-0 g-5">
        <div class="col-lg-5 mb-4 mb-lg-0 order-lg-2" data-aos="fade-left" data-aos-duration="1000">
            <div class="video-wrapper">
                <video class="img-fluid rounded-4 shadow-lg w-100" autoplay muted loop playsinline style="height: auto; object-fit: cover;">
                    <source src="assets/video/exoff.mp4" type="video/mp4">
                </video>
            </div>
        </div>
        <div class="col-lg-7 order-lg-1" data-aos="fade-right" data-aos-duration="1000">
            <h2 class="fw-bold mb-4 display-6" style="color: var(--genbi-blue); line-height: 1.2;">Sejarah & Visi Komunitas</h2>
            <div class="text-secondary lh-lg fs-6" style="text-align: justify;">
                <p>Diresmikan secara nasional pada <strong>11 November 2011</strong>, Generasi Baru Indonesia (GenBI) lahir sebagai ekosistem pembinaan strategis bagi para penerima beasiswa Bank Indonesia. Lebih dari sekadar komunitas, GenBI memfasilitasi mahasiswa dari berbagai perguruan tinggi untuk bertransformasi secara holistik.</p>
                
                <p>Di GenBI Komisariat UIN Bandung, kami percaya bahwa kecerdasan akademik harus diimbangi dengan aksi nyata. Oleh karena itu, komunitas ini difokuskan pada tiga pilar utama:</p>
                
                <ul class="mb-4 text-dark fw-medium" style="padding-left: 1.5rem; line-height: 1.8;">
                    <li><span class="text-danger fw-bold">Kepemimpinan (Leadership):</span> Membentuk karakter pemimpin masa depan yang inovatif.</li>
                    <li><span class="text-danger fw-bold">Kepedulian Sosial (Social Awareness):</span> Mewujudkan empati melalui program kerja berdampak.</li>
                    <li><span class="text-danger fw-bold">Jaringan Profesional (Networking):</span> Membangun kolaborasi tanpa batas.</li>
                </ul>
                
                <p class="mb-0 px-4 py-3 bg-white rounded-3 shadow-sm border-start border-4 border-warning fw-semibold fst-italic">
                    "GenBI UIN Bandung terus berkomitmen mencetak penggerak perubahan menuju masa depan yang lebih unggul."
                </p>
            </div>
        </div>
    </div>
</div>

<div class="hero-container text-center mt-0">
    <div class="container" data-aos="fade-up">
        <h1 class="hero-title-main text-dark mb-2">Struktur <span class="text-danger">Komunitas</span></h1>
        <h4 class="fw-bold text-secondary mb-4">Periode <?php echo $periode_aktif; ?></h4>
        
        <div class="d-flex justify-content-center gap-3 mb-2 period-toggle">
            <a href="profil.php?periode=2024-2025" class="btn <?php echo ($periode_aktif == '2024-2025') ? 'btn-danger' : 'btn-outline-danger'; ?> rounded-pill px-5 py-2 fw-bold">2024 - 2025</a>
            <a href="profil.php?periode=2025-2026" class="btn <?php echo ($periode_aktif == '2025-2026') ? 'btn-danger' : 'btn-outline-danger'; ?> rounded-pill px-5 py-2 fw-bold">2025 - 2026</a>
        </div>
    </div>
</div>
        
<div class="container pb-5">
    <div class="text-center mt-2 mb-4" data-aos="fade-up">
        <h2 class="fw-bold section-title" style="color: var(--genbi-blue);">EX-OFF</h2>
        <div class="mx-auto" style="width: 50px; height: 4px; background: var(--genbi-gold); border-radius: 10px; margin-top: 8px;"></div>
    </div>

    <?php if(!empty($exoff)): ?>
    <div class="row justify-content-center g-4 mb-4">
        <div class="col-md-5 col-lg-3" data-aos="fade-up" data-aos-delay="100">
            <div class="exec-card">
                <img src="<?php echo getFotoPath($periode_aktif, 'EX-OFF', $exoff['Ketua Umum']['foto']); ?>" class="exec-img" onerror="this.src='https://via.placeholder.com/150?text=No+Image'">
                <h5 class="fw-bold mb-1 text-dark"><?php echo $exoff['Ketua Umum']['nama']; ?></h5>
                <span class="badge bg-primary px-3 py-2 rounded-pill mt-2">Ketua Umum</span>
            </div>
        </div>
        <div class="col-md-5 col-lg-3" data-aos="fade-up" data-aos-delay="200">
            <div class="exec-card">
                <img src="<?php echo getFotoPath($periode_aktif, 'EX-OFF', $exoff['Wakil Ketua Umum']['foto']); ?>" class="exec-img" onerror="this.src='https://via.placeholder.com/150?text=No+Image'">
                <h5 class="fw-bold mb-1 text-dark"><?php echo $exoff['Wakil Ketua Umum']['nama']; ?></h5>
                <span class="badge bg-primary px-3 py-2 rounded-pill mt-2">Wakil Ketua Umum</span>
            </div>
        </div>
    </div>

    <div class="row justify-content-center g-4 mb-5">
        <div class="col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="300">
            <div class="exec-card" style="border-top-color: #6c757d;">
                <img src="<?php echo getFotoPath($periode_aktif, 'EX-OFF', $exoff['Sekretaris Umum']['foto']); ?>" class="exec-img" onerror="this.src='https://via.placeholder.com/150?text=No+Image'">
                <h5 class="fw-bold mb-1 text-dark"><?php echo $exoff['Sekretaris Umum']['nama']; ?></h5>
                <span class="badge bg-secondary px-3 py-2 rounded-pill mt-2">Sekretaris Umum</span>
            </div>
        </div>
        <div class="col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="400">
            <div class="exec-card" style="border-top-color: var(--genbi-gold);">
                <img src="<?php echo getFotoPath($periode_aktif, 'EX-OFF', $exoff['Bendahara Umum I']['foto']); ?>" class="exec-img" onerror="this.src='https://via.placeholder.com/150?text=No+Image'">
                <h5 class="fw-bold mb-1 text-dark"><?php echo $exoff['Bendahara Umum I']['nama']; ?></h5>
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mt-2">Bendahara Umum I</span>
            </div>
        </div>
        <div class="col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="500">
            <div class="exec-card" style="border-top-color: var(--genbi-gold);">
                <img src="<?php echo getFotoPath($periode_aktif, 'EX-OFF', $exoff['Bendahara Umum II']['foto']); ?>" class="exec-img" onerror="this.src='https://via.placeholder.com/150?text=No+Image'">
                <h5 class="fw-bold mb-1 text-dark"><?php echo $exoff['Bendahara Umum II']['nama']; ?></h5>
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mt-2">Bendahara Umum II</span>
            </div>
        </div>
    </div>
    <?php else: ?>
        <div class="text-center text-muted mb-5">
            <p>Data pengurus EX-OFF untuk periode <?php echo $periode_aktif; ?> belum tersedia.</p>
        </div>
    <?php endif; ?>

    <div class="text-center my-5" data-aos="fade-up">
        <h2 class="fw-bold section-title" style="color: var(--genbi-blue);">DEPARTEMEN</h2>
        <div class="mx-auto" style="width: 50px; height: 4px; background: var(--genbi-gold); border-radius: 10px; margin-top: 8px;"></div>
    </div>

    <div class="row g-4">
        <?php 
        $query_dept = mysqli_query($koneksi, "SELECT * FROM departemen WHERE id != 'EX-OFF'");
        $delay = 100;
        while($dept = mysqli_fetch_assoc($query_dept)): 
            $dept_id = $dept['id'];
        ?>
        <div class="col-lg-6" data-aos="zoom-in-up" data-aos-delay="<?php echo $delay; ?>">
            
            <div class="dept-box" data-bs-toggle="modal" data-bs-target="#modal<?php echo $dept_id; ?>">
                
                <div class="dept-teks">
                    <h2 class="fw-bold mb-1" style="font-size: 2.2rem; color: var(--genbi-blue);"><?php echo $dept_id; ?></h2>
                    <p class="text-secondary fw-medium mb-0" style="font-size: 0.95rem; line-height: 1.4;">
                        <?php echo $dept['nama_panjang']; ?>
                    </p>
                    <span class="btn-selengkapnya align-items-center gap-2">
                        Explore <i class="bi bi-arrow-right-circle-fill"></i>
                    </span>
                </div>

                <div class="dept-foto">
                    <img src="<?php echo getFotoPath($periode_aktif, $dept_id, $dept['gambar_tim']); ?>" onerror="this.src='https://via.placeholder.com/800x500?text=Tim+GenBI+<?php echo $dept_id; ?>'">
                </div>

            </div>
            </div>

        <div class="modal fade" id="modal<?php echo $dept_id; ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 rounded-4 shadow-lg">
                    <div class="modal-header border-0 px-4 pt-4 pb-0">
                        <h3 class="fw-bold mb-0">Department <span style="color: <?php echo $dept['warna']; ?>;"><?php echo $dept_id; ?></span></h3>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4 p-md-5">
                        
                        <div class="mb-5 bg-white shadow-sm border p-4 rounded-4" style="border-left: 5px solid <?php echo $dept['warna']; ?> !important;">
                            <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                                <i class="bi bi-rocket-takeoff-fill" style="color: <?php echo $dept['warna']; ?>;"></i> Program Kerja:
                            </h5>
                            <div>
                            <?php 
                            $query_pk = mysqli_query($koneksi, "SELECT nama_proker FROM proker_departemen WHERE departemen_id = '$dept_id'");
                            while($pk = mysqli_fetch_assoc($query_pk)): 
                            ?>
                                <span class="proker-tag">
                                    <i class="bi bi-check-circle-fill me-2" style="color: <?php echo $dept['warna']; ?>;"></i> <?php echo $pk['nama_proker']; ?>
                                </span>
                            <?php endwhile; ?>
                            </div>
                        </div>

                        <h5 class="fw-bold text-center mb-4">Pimpinan Departemen</h5>
                        <div class="row g-4 justify-content-center mb-5">
                            <?php
                            $query_pimpinan = mysqli_query($koneksi, "SELECT * FROM pengurus WHERE departemen_id = '$dept_id' AND periode = '$periode_aktif' AND jabatan != 'Anggota' ORDER BY id ASC");
                            while($pimpinan = mysqli_fetch_assoc($query_pimpinan)):
                                $is_kadep = ($pimpinan['jabatan'] == 'Kepala Departemen');
                            ?>
                            <div class="col-6 col-md-4 col-lg-3">
                                <div class="member-profile-card <?php echo $is_kadep ? 'border-2' : ''; ?>" style="<?php echo $is_kadep ? 'border-color : '.$dept['warna'] : ''; ?>">
                                    <img src="<?php echo getFotoPath($periode_aktif, $dept_id, $pimpinan['foto']); ?>" class="profile-img" onerror="this.src='https://via.placeholder.com/200x250?text=No+Image'">
                                    <h6 class="fw-bold mb-1 text-truncate px-2"><?php echo $pimpinan['nama']; ?></h6>
                                    <span class="badge" style="background-color: <?php echo $is_kadep ? $dept['warna'] : '#6c757d'; ?>;">
                                        <?php echo $pimpinan['jabatan']; ?>
                                    </span>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>

                        <h5 class="fw-bold text-center mb-4">Anggota Departemen</h5>
                        <div class="row g-3 justify-content-center">
                            <?php 
                            $query_staff = mysqli_query($koneksi, "SELECT * FROM pengurus WHERE departemen_id = '$dept_id' AND periode = '$periode_aktif' AND jabatan = 'Anggota' ORDER BY nama ASC");
                            while($staff = mysqli_fetch_assoc($query_staff)):
                            ?>
                            <div class="col-6 col-md-3 col-lg-2">
                                <div class="member-profile-card p-2">
                                    <img src="<?php echo getFotoPath($periode_aktif, $dept_id, $staff['foto']); ?>" class="profile-img w-100" style="height: 120px;" onerror="this.src='https://via.placeholder.com/150x200?text=No+Image'">
                                    <h6 class="fw-bold mb-1 mt-2 text-truncate" style="font-size: 0.8rem;"><?php echo $staff['nama']; ?></h6>
                                    <small class="text-muted" style="font-size: 11px;">Anggota</small>
                                </div>
                            </div>
                            <?php endwhile; ?> 
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <?php 
        $delay += 100;
        endwhile; 
        ?>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        once: true, /* Animasi jalan sekali aja pas discroll ke bawah */
        offset: 100, /* Kapan animasi mulai jalan */
    });
</script>

<?php include 'includes/footer.php'; ?>