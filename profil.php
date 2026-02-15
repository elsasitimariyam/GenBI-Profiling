<?php include 'includes/header.php'; include 'includes/navbar.php'; ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    :root {
        --genbi-blue: #0d6efd;
        --genbi-red: #dc3545;
        --genbi-gold: #ffc107;
        --genbi-dark-blue: #1e3a8a;
    }
    
    /* STYLE DARI HALAMAN PROFIL */
    .page-header {
        background: linear-gradient(rgba(13, 110, 253, 0.9), rgba(11, 31, 69, 0.9)), url('assets/img/fotobersama.JPG');
        background-size: cover;
        background-position: center;
        padding: 160px 0 100px;
        color: white;
        margin-bottom: 0;
        clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
    }

    .card-visi {
        background: white;
        border-top: 5px solid var(--genbi-blue);
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: transform 0.3s;
        position: relative;
        z-index: 2;
    }

    .misi-box {
        background: #fff;
        border: 1px solid #f0f0f0;
        border-radius: 12px;
        padding: 25px;
        height: 100%;
        box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }
    .misi-box::before {
        content: "";
        position: absolute;
        top: 0; left: 0; width: 5px; height: 100%;
        background: var(--genbi-gold);
    }

    .tujuan-item {
        background-color: #fff;
        border-left: 4px solid var(--genbi-red);
        padding: 20px;
        margin-bottom: 15px;
        border-radius: 0 10px 10px 0;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

   /* Warna kustom sesuai referensi gambar */
    .text-dark-grey {
        color: #333333; 
    }
    
    .text-highlight-red {
        color: #ff3b3b; 
    }

/* Mengatur jarak dari bagian Visi/Misi ke judul Struktur agar menempel rapat */
    .container.py-5.mb-5 {
        margin-bottom: 0 !important; 
        padding-bottom: 20px !important;
    }

    .hero-container {
        background: #f4f7f9;
        padding: 30px 0; /* Padding kecil agar container tidak terlalu tinggi */
        margin: 0; 
        position: relative;
    }

    /* KUNCI UTAMA: line-height rendah agar teks menumpuk rapat */
    .hero-title-main {
        font-size: 3.8rem; 
        font-weight: 800;
        letter-spacing: -1.5px;
        line-height: 1; /* Sangat rapat sesuai gambar */
        margin-bottom: 5px;
    }

    .hero-subtitle {
        font-size: 2.2rem;
        font-weight: 800;
        letter-spacing: -1px;
        line-height: 1; /* Sangat rapat sesuai gambar */
        margin-bottom: 5px;
    }

    /* Merapatkan jarak ke section EX-OFF di bawahnya */
    .container.pb-5 {
        padding-top: 40px !important;
    }

    h2.text-center.fw-bold.mb-4 {
        margin-top: 0;
        margin-bottom: 20px !important;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .exec-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        border-top: 6px solid var(--genbi-dark-blue);
        transition: transform 0.3s ease;
        height: 100%;
    }

    .exec-img {
        width: 160px;
        height: 200px;
        object-fit: cover;
        border-radius: 15px;
        margin-bottom: 15px;
        background: #f8f9fa;
    }

    /* Card Department - Desain Overlay Gambar */
    .dept-box {
        position: relative;
        height: 280px;
        border-radius: 30px;
        overflow: hidden;
        margin-bottom: 25px;
        cursor: pointer;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .dept-box img {
        width: 100%; height: 100%;
        object-fit: cover; 
        object-position: 20% 60%;
        transition: transform 0.6s ease;
        filter: brightness(0.6);
    }
    .dept-box:hover img { transform: scale(1.05); filter: brightness(0.4); }
    
    .dept-overlay {
        position: absolute;
        bottom: 30px; left: 30px;
        color: white;
    }

    .proker-tag {
        font-size: 0.75rem;
        background: #f1f5f9;
        padding: 6px 14px;
        border-radius: 50px;
        margin: 4px;
        display: inline-block;
        color: #0d6efd;
        font-weight: 600;
        border: 1px solid #e2e8f0;
    }

    .member-profile-card {
        background: #fff;
        border-radius: 20px;
        padding: 15px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border: 1px solid #eee;
        height: 100%;
    }

    .profile-img {
        width: 100%;
        max-width: 130px;
        height: 160px;
        object-fit: cover;
        border-radius: 15px;
        margin-bottom: 12px;
    }

    .section-title {
    font-size: 2rem;
    letter-spacing: 2px;
}

.section-line {
    width: 60px;
    height: 4px;
    background: var(--genbi-gold);
    border-radius: 10px;
    margin-top: 8px;
}
</style>

<div class="page-header text-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-2">Tentang GenBI</h1>
        <p class="lead opacity-75">Mengenal lebih dekat Generasi Baru Indonesia</p>
    </div>
</div>

<div class="container py-5" style="margin-top: -20px;">
    <div class="row align-items-center mb-5">
        <div class="col-lg-6 mb-4 mb-lg-0 order-lg-2">
            <video class="img-fluid rounded-4 shadow-lg"
       autoplay muted loop playsinline
       style="width: 100%; height: auto; object-fit: cover;">
    <source src="assets/video/exoff.mp4" type="video/mp4">
</video>

        </div>
        <div class="col-lg-6 order-lg-1">
            <h2 class="fw-bold mb-4 display-6" style="color: var(--genbi-blue);">Sejarah Singkat GenBI</h2>
            <p class="text-secondary lh-lg" style="text-align: justify;">
                Generasi Baru Indonesia (GenBI) merupakan sebuah komunitas penerima beasiswa dari Bank Indonesia yang berdiri sejak <strong>11 November 2011</strong>. Komunitas ini dibentuk sebagai wadah pembinaan bagi mahasiswa berprestasi dari berbagai Perguruan Tinggi.
            </p>
            <p class="text-secondary lh-lg" style="text-align: justify;">
                Di bawah bimbingan Bank Indonesia, anggota GenBI diberdayakan melalui berbagai pelatihan kepemimpinan untuk menjadi <em>Frontliners</em>, <em>Agent of Change</em>, dan <em>Future Leaders</em>.
            </p>
        </div>
    </div>

    <div class="row justify-content-center mb-5">
        <div class="col-lg-10">
            <div class="card-visi p-5 text-center">
                <div class="mb-3">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold">VISI KAMI</span>
                </div>
                <h3 class="fw-bold mb-0" style="line-height: 1.5;">
                    "Menjadikan kaum muda Indonesia sebagai generasi yang kompeten dalam berbagai bidang keilmuan serta dapat membawa perubahan positif dan menjadi inspirasi bagi bangsa dan negara."
                </h3>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold" style="color: var(--genbi-blue);">Misi GenBI</h2>
            <p class="text-muted">Empat pilar utama pergerakan kami.</p>
        </div>
        <?php 
        $misi_data = [
            ['INITIATE', 'lightning-charge-fill', 'text-warning', 'Menggagas berbagai kegiatan pemberdayaan masyarakat.'],
            ['ACT', 'trophy-fill', 'text-danger', 'Menjadi garda terdepan dalam aksi nyata pembangunan bangsa.'],
            ['SHARE', 'people-fill', 'text-primary', 'Peduli dan berkontribusi untuk pemberdayaan masyarakat.'],
            ['INSPIRE', 'megaphone-fill', 'text-success', 'Berbagi inspirasi untuk menjadi energi bagi negeri.']
        ];
        foreach($misi_data as $m): ?>
        <div class="col-md-6">
            <div class="misi-box">
                <div class="d-flex align-items-start">
                    <div class="me-3"><i class="bi bi-<?php echo $m[1]; ?> fs-1 <?php echo $m[2]; ?>"></i></div>
                    <div>
                        <h4 class="fw-bold" style="color: var(--genbi-blue);"><?php echo $m[0]; ?></h4>
                        <p class="mb-0 text-secondary"><?php echo $m[3]; ?></p>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="hero-container text-center">
    <div class="container position-relative" style="z-index: 1;">
        <h1 class="hero-title-main text-dark-grey">
            Struktur <span class="text-highlight-red">Komunitas</span>
        </h1>
        
        <h2 class="hero-subtitle text-dark-grey">
            GenBI <span class="text-highlight-red">UIN Bandung</span>
        </h2>
        
        <h3 class="hero-subtitle text-dark-grey">
            Periode <span class="text-highlight-red">2024-2025</span>
        </h3>
        
        <div class="mx-auto mt-2" style="width: 40px; height: 4px; background: #ff3b3b; border-radius: 10px;"></div>
    </div>
</div>

<div class="container pb-5">

    <!-- EX-OFF TITLE -->
    <div class="text-center mb-5">
        <h2 class="fw-bold section-title">EX-OFF</h2>
        <div class="section-line mx-auto"></div>
    </div>

    <!-- ROW 1 -->
    <div class="row justify-content-center g-4 mb-4">
        <div class="col-md-4 col-lg-3">
            <div class="exec-card">
                <img src="assets/img/<?php echo rawurlencode('Acep Akmal Saeful Rachman (Ketua Umum).jpg'); ?>" 
                     class="exec-img shadow-sm">
                <h5 class="fw-bold mb-1">Acep Akmal Saeful Rachman</h5>
                <p class="text-muted small">Ketua Umum</p>
            </div>
        </div>

        <div class="col-md-4 col-lg-3">
            <div class="exec-card">
                <img src="assets/img/<?php echo rawurlencode('Yara Ummul Umara (Wakil Ketua Umum).jpg'); ?>" 
                     class="exec-img shadow-sm">
                <h5 class="fw-bold mb-1">Yara Ummul Umara</h5>
                <p class="text-muted small">Wakil Ketua Umum</p>
            </div>
        </div>
    </div>

    <!-- ROW 2 (SEJAJAR 3 ORANG) -->
    <div class="row justify-content-center g-4 mb-5">

        <div class="col-md-4 col-lg-3">
            <div class="exec-card" style="border-top-color: #6c757d;">
                <img src="assets/img/Ahmad Arifin (Sekretaris Umum).jpg" 
                     class="exec-img shadow-sm">
                <h5 class="fw-bold mb-1">Ahmad Arifin</h5>
                <p class="text-muted small">Sekretaris Umum</p>
            </div>
        </div>

        <div class="col-md-4 col-lg-3">
            <div class="exec-card" style="border-top-color: var(--genbi-gold);">
                <img src="assets/img/Nisa Sania (Bendahara Umum I).jpg" 
                     class="exec-img shadow-sm">
                <h5 class="fw-bold mb-1">Nisa Sania</h5>
                <p class="text-muted small">Bendahara Umum I</p>
            </div>
        </div>

        <div class="col-md-4 col-lg-3">
            <div class="exec-card" style="border-top-color: var(--genbi-gold);">
                <img src="assets/img/Hakiki Ramadhan (Bendahara Umum II).jpg" 
                     class="exec-img shadow-sm">
                <h5 class="fw-bold mb-1">Hakiki Ramadhan</h5>
                <p class="text-muted small">Bendahara Umum II</p>
            </div>
        </div>

    </div>
</div>

</div>

    <?php
    $departments = [
        "HRD" => [
            "color" => "#0d6efd", "full_name" => "Human Resource Development",
            "dept_img" => "Foto Bersama HRD.jpg",
            "lead" => ["Alifia Nur Basanti", "Kepala Departemen", "Alifia Nur Basanti (Kepala Departemen).jpg"],
            "sec" => ["Shafa Dwi Parti", "Sekretaris", "Shafa Dwi Parti (Sekretaris).jpg"],
            "proker" => ["GenBI Profiling", "GenBI Mind Mapping Skill", "GenBI Bukberin", "GenBI Career Path", "GenBI Farewell Party", "GenBI Apresiasi"],
            "staff" => [
                ["Alfath Fadillah R", "Alfath Fadillah Ridwannur (anggota).jpg"], ["Alya Apriani", "Alya Apriani (anggota).jpg"], 
                ["Aulia Putri Juhara", "Aulia Putri Juhara (anggota).jpg"], ["Elsa Siti Mariyam", "Elsa Siti Maryam (anggota).jpg"], 
                ["Farrah Alila Bariza","Farrah Alila Bariza Tanjung (anggota).jpg"], ["Hafiyya Nailul Fadhla", "Hafiyya Nailul Fadhla (anggota).jpg"], 
                ["M Rifqi Nurhidayat", "M Rifqi Nurhidayat (anggota).jpg"], ["Mely Karmila", "Mely Karmila (anggota).jpg"],
                ["Rahma Wati", "Rahma Wati (anggota).jpg"], ["Tulus Pariz Mahbub", "Tulus Pariz Mahbub (anggota).jpg"], ["Yuda Saputra", "Yuda Saputra (anggota).jpg"]
            ]
        ],
        "ENVY" => [
            "color" => "#198754", "full_name" => "Environment (Lingkungan Hidup)",
            "dept_img" => "Foto Bersama Envy.jpg",
            "lead" => ["Rubby Ananda Nurman", "Kepala Departemen", "Rubby Ananda Nurman (kepala departemen).jpg"], 
            "sec" => ["Frilda Sulistya Prasetya", "Sekretaris", "Frilda Sulistya Prasetya (sekretaris) .jpg"],
            "proker" => ["GreenBI Fest", "GenCare", "GEMBIRA", "GenBlood"],
            "staff" => [
                ["Ahmad Yusup", "Ahmad Yusup (anggota).jpg"], ["Alya Nur Mutmainah", "Alya Nur Mutmainah (anggota).jpg"],
                ["Dini Inayatilah", "Dini Inayatilah (anggota).jpg"], ["Haifa Nur Jubaidah", "Haifa Nur Jubaidah (anggota).jpg"],
                ["M. Akasyah A", "M. Akasyah Abdurrachman (anggota).jpg"], ["M. Raihan Maghribi", "Muhammad Raihan Maghribi (anggota).jpg"],
                ["Muhamad Zakariya", "Muhamad Zakariya (anggota).jpg"], ["Nabila Nandayanti", "Nabila Nandayanti (anggota).jpg"],
                ["Rizky Dwi Cahyani", "Rizky Dwi Cahyani (anggota).jpg"], ["Sabilla Anggraeni", "Sabilla Anggraeni (anggota).jpg"],
                ["Sahara Putri A", "Sahara Putri Amiliana (anggota).jpg"], ["Sherli Inggriani H", "Sherli Inggriani Harahap (anggota).jpg"]
            ]
        ],
        "ECO" => [
            "color" => "#6610f2", "full_name" => "Economy & Entrepreneur",
            "dept_img" => "Foto Bersama ECO.jpg",
            "lead" => ["T Raja Muda Al Qausar", "Kepala Departemen", "T Raja Muda Al Qausar (Kepala Departemen).jpg"], 
            "sec" => ["Sellvy Anggraeni Mihardja", "Sellvy Anggraeni Mihardja (sekretaris).jpg"],
            "proker" => ["GenBI QRISTAP Challenge", "GenBI Insight"],
            "staff" => [
                ["Agim Ridwanuloh", "Agim Ridwanuloh (anggota).jpg"], ["Balqis Suhailimuna", "Balqis Suhailimuna Faza (anggota).jpg"],
                ["Dita Yasmin A", "Dita Yasmin Aprilianti (anggota).jpg"], ["Hasna Nada N", "Hasna Nada Nadyyra (anggota).jpg"],
                ["Himatul Aliyah", "Himatul Aliyah (anggota).jpg"], ["M Ariyo Mumtaz", "M Ariyo Mumtaz (anggota).jpg"],
                ["Mia Maulidina", "Mia Maulidina (anggota).jpg"], ["Nashwa Ratna Safia", "Nashwa Ratna Safia (anggota).jpg"],
                ["Risya Mar'atusholihah", "Risya Mar'atusholihah (anggota).jpg"], ["Sabrina Nuril Mayla", "Sabrina Nuril Mayla (anggota).jpg"],
                ["Salsabila Safitri", "Salsabila Safitri Rahmadani (anggota).jpg"], ["Salsabila Syipa", "Salsabila Syipa Putri P (anggota).jpg"]
            ]
        ],
        "EDU" => [
            "color" => "#ffc107", "full_name" => "Education (EDU)",
            "dept_img" => "Foto Bersama EDU.jpg",
            "lead" => ["Ghea Ainun Zulfa", "Kepala Departemen", "Ghea Ainun Zulfa (Kepala Departemen).jpg"],
            "sec" => ["Siti Amalia Nurfadhillah", "Siti Amalia Nurfadhillah (Sekretaris).jpg"],
            "proker" => ["BI Corner", "GenBI Goes to School", "BI Journaling"],
            "staff" => [
                ["Annissa Nurlaila", "Annissa Nurlaila (anggota).jpg"], ["Basit Abdul Jabbar", "Basit Abdul Jabbar (anggota).jpg"],
                ["Elnida Rahmadiansyah", "Elnida Rahmadiansyah (anggota).jpg"], ["Fitri Annisa", "Fitri Annisa (anggota).jpg"], 
                ["Hakseno Ahmad F", "Hakseno Ahmad Fahrezi (anggota).jpg"], ["Hemalia Zahra", "Hemalia Zahra (anggota).jpg"], 
                ["Ifan Hamdani", "Ifan Hamdani (anggota).jpg"], ["Kinari Azaliya", "Kinari Azaliya (anggota).jpg"], 
                ["M Nazril Al-Bukhary", "Muhammad Nazril Al-Bukhary (anggota).jpg"], ["Mutiara Rahma J", "Mutiara Rahma Juwita (anggota).jpg"], 
                ["Nisrina Aliya T", "Nisrina Aliya Tharifah (anggota).jpg"], ["Rafiqa Putri S", "Rafiqa Putri Shabrina (anggota).jpg"]
            ]
        ],
        "MEDCOM" => [
            "color" => "#dc3545", "full_name" => "Media & Communication",
            "dept_img" => "Foto Bersama Medcom.jpg",
            "lead" => ["Mufti Deva Multazam", "Kepala Departemen", "Mufti Dava Multazam (kepala departemen).jpg"],
            "sec" => ["Nanda Fadilah", "Sekretaris", "Nanda Fadilah (Sekretaris).jpg"],
            "proker" => ["Press Release", "GenBI New Me", "PHBI PHBN", "Medcom Bersinergi", "After Movie"],
            "staff" => [
                ["Aqila Nurfadhilah", "Aqila Nurfadhilah (anggota).jpg"], ["Aulia Evawani L", "Aulia Evawani Larissa (anggota).jpg"], 
                ["Azizah Hanim T", "Azizah Hanim Tsurayya (anggota).jpg"], ["Essa Fikri Fadilah", "Essa Fikri Fadilah (anggota).jpg"], 
                ["Fadiah Najlakayla M", "Fadiah Najlakayla Muliana (anggota).jpg"], ["Fereel Muhamad I", "Fereel Muhamad Irsyad A (anggota).jpg"], 
                ["Firmansah", "Firmansah (anggota).jpg"], ["Ghefira Nastainu", "Ghefira Nastainu (anggota).jpg"], 
                ["Khansa Nadya Khaeri", "Khansa Nadya Khaeri (anggota).jpg"], ["Mugni Ibadurohman", "Mugni Ibadurohman (anggota).jpg"], 
                ["Nabil Ahmad Rasikh", "Nabil Ahmad Rasikh (anggota).jpg"], ["Silmi Nur Azizah", "Silmi Nur Azizah (anggota).jpg"]
            ]
        ]
    ];
    ?>

    <div class="text-center my-5">
    <h2 class="fw-bold section-title">Department</h2>
    <div class="section-line mx-auto"></div>
</div>
    <div class="row g-4">
        <?php foreach($departments as $name => $info): ?>
        <div class="col-md-6">
    <div class="dept-box shadow" data-bs-toggle="modal" data-bs-target="#modal<?php echo $name; ?>">
        <img src="assets/img/<?php echo $info['dept_img']; ?>" 
             onerror="this.src='https://via.placeholder.com/800x500?text=Tim+GenBI+<?php echo $name; ?>'">
        
        <div class="dept-overlay">
            <h2 class="fw-bold mb-0"><?php echo $name; ?></h2>
            <p class="small mb-2 opacity-75"><?php echo $info['full_name']; ?></p>
            <span class="btn-selengkapnya">Lihat Tim & Proker &rarr;</span>
        </div>
    </div>
</div>

        <div class="modal fade" id="modal<?php echo $name; ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 rounded-5 shadow-lg">
                    <div class="modal-header border-0 px-4 pt-4">
                        <h4 class="fw-bold">Department <span style="color: <?php echo $info['color']; ?>;"><?php echo $name; ?></span></h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        
                        <div class="mb-5 bg-light p-4 rounded-4">
                            <h5 class="fw-bold mb-3">Program Kerja:</h5>
                            <?php foreach($info['proker'] as $pk): ?>
                                <span class="proker-tag">
                                    <i class="bi bi-check2-all me-1"></i> <?php echo $pk; ?>
                                </span>
                            <?php endforeach; ?>
                        </div>

                        <h5 class="fw-bold text-center mb-4">Pimpinan Departemen</h5>
                        <div class="row g-4 justify-content-center mb-5">
                            <div class="col-6 col-md-4 col-lg-3">
                                <div class="member-profile-card border-2" style="border-color: <?php echo $info['color']; ?>;">
                                    <img src="assets/img/<?php echo rawurlencode($info['lead'][2]); ?>" class="profile-img" onerror="this.src='https://via.placeholder.com/200x250?text=Kadep'">
                                    <h6 class="fw-bold mb-0"><?php echo $info['lead'][0]; ?></h6>
                                    <small class="fw-bold" style="color: <?php echo $info['color']; ?>;"><?php echo $info['lead'][1]; ?></small>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-3">
                                <div class="member-profile-card">
                                    <img src="assets/img/<?php echo rawurlencode($info['sec'][2]); ?>" class="profile-img" onerror="this.src='https://via.placeholder.com/200x250?text=Sekre'">
                                    <h6 class="fw-bold mb-0 text-truncate px-2"><?php echo $info['sec'][0]; ?></h6>
                                    <small class="text-muted">Sekretaris Departemen</small>
                                </div>
                            </div>
                        </div>

                        <h5 class="fw-bold text-center mb-4">Anggota Departemen</h5>
                        <div class="row g-3 justify-content-center">
                            <?php foreach($info['staff'] as $staff): ?>
                            <div class="col-6 col-md-3 col-lg-2">
                                <div class="member-profile-card p-2">
                                    <img src="assets/img/<?php echo rawurlencode($staff[1]); ?>" class="profile-img w-100" style="height: 140px;" onerror="this.src='https://via.placeholder.com/150x200?text=Anggota'">
                                    <h6 class="fw-bold mb-0 mt-1" style="font-size: 0.75rem;"><?php echo $staff[0]; ?></h6>
                                    <small class="text-muted" style="font-size: 10px;">Anggota</small>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>