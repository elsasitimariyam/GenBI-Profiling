<?php 
// 1. Panggil Header, Navbar, & Koneksi
include 'includes/header.php'; 
include 'includes/navbar.php'; 
include 'koneksi.php'; // Tambahkan pemanggilan database

// Ambil 5 data dokumentasi (kegiatan) terbaru berdasarkan ID menurun
$query_dokumentasi = mysqli_query($koneksi, "SELECT * FROM kegiatan ORDER BY id DESC LIMIT 5");

// Ambil 3 data artikel (GenBI Journal) terbaru berdasarkan ID menurun
$query_artikel = mysqli_query($koneksi, "SELECT * FROM artikel ORDER BY id DESC LIMIT 3");
?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Caveat:wght@600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    :root {
        --primary-color: #213D89; /* Biru Gelap GenBI */
        --primary-light: #e0e7ff; 
        --accent-color: #d4af37;  /* Emas GenBI */
        --danger-color: #ce3a3a;  
        --light-bg: #f8fafc;      
        --dark-text: #0f172a;
        --gray-text: #64748b;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--light-bg);
        color: var(--dark-text);
    }

    /* ==============================================
       HERO & MENU (Video Background)
       ============================================== */
    .hero-section {
        padding: 160px 0 140px;
        min-height: 75vh;
        display: flex; 
        align-items: center; 
        position: relative;
        overflow: hidden; 
    }
    .hero-video-bg {
        position: absolute; top: 50%; left: 50%; min-width: 100%; min-height: 100%;
        width: auto; height: auto; transform: translateX(-50%) translateY(-50%);
        z-index: -2; object-fit: cover; 
    }
    .hero-overlay {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(15, 23, 42, 0.7); z-index: -1;
    }
    .hero-section .container { position: relative; z-index: 1; }
    
    .hero-title-script { font-family: 'Caveat', cursive; font-size: 3rem; color: #fff; margin-bottom: 0; display: block; letter-spacing: 1px; }
    .hero-title-main { font-size: 5rem; font-weight: 700; color: #fff; line-height: 1.1; }
    .hero-title-main span { color: var(--accent-color); }
    .hero-subtitle { color: #f1f5f9; font-size: 1.15rem; max-width: 780px; margin-top: 25px; margin-bottom: 40px; line-height: 1.7; }
    
    .btn-primary-custom { background-color: var(--primary-color); color: white !important; border-radius: 50px; padding: 12px 32px; font-weight: 500; border: 2px solid var(--primary-color); transition: 0.3s; }
    .btn-primary-custom:hover { background-color: #152b69; border-color: #152b69; transform: translateY(-2px); }
    .btn-outline-white { background-color: transparent; color: white !important; border: 2px solid white; border-radius: 50px; padding: 12px 32px; transition: 0.3s; font-weight: 500; }
    .btn-outline-white:hover { background-color: white; color: var(--primary-color) !important; transform: translateY(-2px); }

    .floating-menu { background: white; border-radius: 16px; padding: 10px 20px; box-shadow: 0 12px 40px rgba(0,0,0,0.08); margin-top: -50px; position: relative; z-index: 20; display: flex; justify-content: space-between; align-items: center; border: 1px solid rgba(226, 232, 240, 0.8); overflow-x: auto;}
    .menu-item { text-align: center; text-decoration: none; color: var(--gray-text); font-size: 0.8rem; font-weight: 600; min-width: 90px; padding: 12px 8px; border-radius: 12px; transition: 0.25s; display: flex; flex-direction: column; align-items: center; gap: 4px; }
    .menu-item i { font-size: 1.4rem; color: var(--primary-color); }
    .menu-item.active, .menu-item:hover { background-color: var(--primary-color); color: white !important; }
    .menu-item.active i, .menu-item:hover i { color: white !important; }
    
    .news-ticker { display: flex; gap: 15px; margin-top: 30px; align-items: center; overflow: hidden; width: 100%;}
    .badge-news { background-color: var(--primary-color); color: white; padding: 10px 20px; border-radius: 8px; font-size: 0.85rem; font-weight: 700; white-space: nowrap; }
    .news-ticker-item { background: white; border-radius: 8px; height: 44px; display: flex; align-items: center; overflow: hidden; flex-grow: 1; border: 1px solid #f1f5f9; box-shadow: 0 2px 12px rgba(0,0,0,0.03);}
    .marquee-content { display: flex; white-space: nowrap; animation: scrollText 25s linear infinite; }
    .ticker-text { margin-right: 50px; }
    @keyframes scrollText { 0% { transform: translateX(100%); } 100% { transform: translateX(-100%); } }

    /* ==============================================
       TITLES & SECTIONS
       ============================================== */
    .section-title { font-size: 2.2rem; font-weight: 800; color: var(--primary-color); letter-spacing: -0.5px; line-height: 1.2;}
    .section-title span { color: var(--dark-text); }
    
    /* Foto Sejarah Singkat */
    .history-img {
        width: 100%;
        border-radius: 20px;
        border: 4px solid var(--accent-color); /* Garis bingkai emas */
        box-shadow: 0 15px 35px rgba(212, 175, 55, 0.25); /* Bayangan emas */
        object-fit: cover;
        height: 350px;
    }

    /* Program Kerja Card (Desain Minimalis 5 Kolom) */
    .proker-card-minimal {
        background: white;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
        height: 100%;
        transition: 0.3s;
    }
    .proker-card-minimal:hover {
        box-shadow: 0 12px 30px rgba(0,0,0,0.08);
        transform: translateY(-5px);
        border-color: var(--primary-color);
    }
    .grid-number { 
        background: var(--primary-light); 
        color: var(--primary-color); 
        font-weight: 800; 
        border-radius: 8px; 
    }

    /* Dokumentasi Terbaru Banner */
    .doc-banner {
        background: white;
        border-radius: 20px;
        border: 2px solid var(--accent-color);
        box-shadow: 0 10px 30px rgba(212, 175, 55, 0.15);
    }
    .doc-banner-img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 16px;
    }
    .btn-nav-slider {
        background-color: var(--accent-color);
        color: white;
        border: none;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.3s;
    }
    .btn-nav-slider:hover { background-color: #bfa136; transform: scale(1.05); }

    /* Artikel / GenBI Menulis */
    .article-section { padding-top: 40px; border-top: 1px solid #e2e8f0; }
    .article-card { background: white; border-radius: 16px; overflow: hidden; border: 1px solid #e2e8f0; transition: 0.3s; height: 100%; display: flex; flex-direction: column; box-shadow: 0 4px 15px rgba(0,0,0,0.02);}
    .article-card:hover { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(0,0,0,0.08); }
    .article-img { width: 100%; height: 180px; object-fit: cover; }
    .article-body { padding: 24px; flex-grow: 1; display: flex; flex-direction: column; }
    .article-meta { font-size: 0.75rem; color: var(--primary-color); font-weight: 600; margin-bottom: 10px; display: flex; align-items: center; gap: 8px;}
    .article-meta span { background: var(--primary-light); padding: 4px 10px; border-radius: 4px; }
    .article-card h5 { font-size: 1.1rem; font-weight: 700; margin-bottom: 12px; color: var(--dark-text); line-height: 1.4;}
    .article-card p { font-size: 0.85rem; color: var(--gray-text); line-height: 1.6; margin-bottom: 20px; flex-grow: 1;}
    .article-link { font-size: 0.85rem; font-weight: 600; color: var(--primary-color); text-decoration: none; display: flex; align-items: center; gap: 5px; transition: 0.2s;}
    .article-link:hover { color: var(--accent-color); gap: 8px;}

    /* Chatbot */
    .chatbot-widget { position: fixed; right: 20px; bottom: 90px; z-index: 999; background: white; border-radius: 20px; padding: 12px 18px; display: flex; align-items: center; gap: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.12); border: 1px solid #e2e8f0; cursor: pointer; transition: 0.3s; }
    .chatbot-widget:hover { transform: translateY(-5px); box-shadow: 0 12px 40px rgba(0,0,0,0.18); }
    .chatbot-avatar { width: 45px; height: 45px; background: linear-gradient(135deg, #213D89, #2563eb); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem; }
    .chat-window { position: fixed; right: 20px; bottom: 90px; width: 350px; background: white; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.15); z-index: 1000; overflow: hidden; display: flex; flex-direction: column; border: 1px solid #e2e8f0; transition: 0.3s ease-in-out;}
    .chat-header { background: var(--primary-color); color: white; padding: 15px; display: flex; justify-content: space-between; align-items: center; font-weight: 600; }
    .chat-body { padding: 15px; height: 320px; overflow-y: auto; background: #f8fafc; display: flex; flex-direction: column; gap: 10px; }
    .chat-bubble { max-width: 85%; padding: 10px 14px; border-radius: 15px; font-size: 0.85rem; line-height: 1.4; }
    .bot-bubble { background: white; border: 1px solid #e2e8f0; align-self: flex-start; border-bottom-left-radius: 2px; }
    .user-bubble { background: var(--primary-color); color: white; align-self: flex-end; border-bottom-right-radius: 2px; }
    .chat-footer { padding: 12px; border-top: 1px solid #e2e8f0; background: white; }
    .q-btn { display: inline-block; background: var(--primary-light); color: var(--primary-color); border: 1px solid var(--primary-color); padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; margin: 3px; cursor: pointer; font-weight: 500; transition: 0.2s;}
    .q-btn:hover { background: var(--primary-color); color: white; }
</style>

<section class="hero-section">
    <video id="heroVideo" autoplay muted playsinline class="hero-video-bg">
        <source src="assets/video/raker.mp4" type="video/mp4">
        Browser Anda tidak mendukung pemutaran video latar belakang.
    </video>
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="col-lg-10">
            <span class="hero-title-script text-white">Energi untuk Negeri</span>
            <h1 class="hero-title-main">Generasi Baru <br><span>Indonesia</span></h1>
            <p class="hero-subtitle">Komunitas Mahasiswa Penerima Beasiswa Bank Indonesia yang siap menjadi Front Liner, Agent of Change, dan Future Leader.</p>
            <div class="d-flex gap-3">
                <a href="profil.php" class="btn btn-primary-custom">Tentang Kami</a>
                <a href="#main-content" class="btn btn-outline-white">Lihat Kegiatan</a>
            </div>
        </div>
    </div>
</section>

<div class="container" id="main-content">
    
    <div class="floating-menu">
        <a href="artikel.php" class="menu-item"><i class="bi bi-newspaper"></i> BERITA</a>
        <a href="profil.php" class="menu-item"><i class="bi bi-person-circle"></i> PROFIL</a>
        <a href="profil.php#struktur" class="menu-item"><i class="bi bi-diagram-3"></i> DEPARTEMENT</a>
        <a href="dokumentasi.php" class="menu-item"><i class="bi bi-images"></i> GALERI</a>
        <a href="prestasi.php" class="menu-item"><i class="bi bi-award"></i> PRESTASI</a>
        <a href="kontak.php" class="menu-item"><i class="bi bi-chat-dots"></i> KONTAK</a>
    </div>

    <div class="news-ticker mb-5">
        <div class="news-ticker-item d-flex align-items-center px-3">
            <div id="typing-text" class="fw-bold text-dark mx-auto"></div>
        </div>
    </div>

    <div class="row align-items-center mb-5 pb-4">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <h2 class="section-title mb-3">SEJARAH SINGKAT <br><span>GENBI UIN BANDUNG</span></h2>
            <p class="text-secondary lh-lg mb-0" style="text-align: justify; font-size: 0.95rem;">
                Generasi Baru Indonesia (GenBI) merupakan sebuah komunitas penerima beasiswa dari Bank Indonesia yang berdiri sejak 11 November 2011. Komunitas ini dibentuk sebagai wadah pembinaan bagi mahasiswa berprestasi dari berbagai Perguruan Tinggi untuk mengasah kepemimpinan, kepedulian sosial, serta kemampuan adaptasi dalam menghadapi tantangan global.
                GenBI UIN Bandung aktif melaksanakan berbagai program kerja dedikatif, mewujudkan komitmen nyata sebagai pilar utama transformasi bangsa menuju masa depan yang lebih baik.
            </p>
        </div>
        <div class="col-lg-6 px-lg-4">
            <img src="assets/img/2025-2026/Dokumentasi/fotobersama.JPG" alt="Sejarah GenBI" class="history-img" onerror="this.src='https://via.placeholder.com/600x400'">
        </div>
    </div>

    <div class="mb-5 pb-2">
        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-5 g-3">
            
            <div class="col">
                <div class="proker-card-minimal">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="grid-number fs-6 px-3 py-1 mb-0">01</span>
                        <i class="bi bi-briefcase fs-4 text-warning"></i>
                    </div>
                    <p class="text-uppercase text-muted mb-1" style="font-size: 0.65rem; font-weight: 700; letter-spacing: 0.5px;">Departement</p>
                    <h4 class="fw-bold mb-0" style="color: var(--primary-color);">HRD</h4>
                </div>
            </div>

            <div class="col">
                <div class="proker-card-minimal">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="grid-number fs-6 px-3 py-1 mb-0">02</span>
                        <i class="bi bi-graph-up-arrow fs-4 text-warning"></i>
                    </div>
                    <p class="text-uppercase text-muted mb-1" style="font-size: 0.65rem; font-weight: 700; letter-spacing: 0.5px;">Departement</p>
                    <h4 class="fw-bold mb-0" style="color: var(--primary-color);">ECO</h4>
                </div>
            </div>

            <div class="col">
                <div class="proker-card-minimal">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="grid-number fs-6 px-3 py-1 mb-0">03</span>
                        <i class="bi bi-tree fs-4 text-warning"></i>
                    </div>
                    <p class="text-uppercase text-muted mb-1" style="font-size: 0.65rem; font-weight: 700; letter-spacing: 0.5px;">Departement</p>
                    <h4 class="fw-bold mb-0" style="color: var(--primary-color);">ENVY</h4>
                </div>
            </div>

            <div class="col">
                <div class="proker-card-minimal">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="grid-number fs-6 px-3 py-1 mb-0">04</span>
                        <i class="bi bi-megaphone fs-4 text-warning"></i>
                    </div>
                    <p class="text-uppercase text-muted mb-1" style="font-size: 0.65rem; font-weight: 700; letter-spacing: 0.5px;">Departement</p>
                    <h4 class="fw-bold mb-0" style="color: var(--primary-color);">MEDCOM</h4>
                </div>
            </div>

            <div class="col">
                <div class="proker-card-minimal">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="grid-number fs-6 px-3 py-1 mb-0">05</span>
                        <i class="bi bi-person-badge fs-4 text-warning"></i>
                    </div>
                    <p class="text-uppercase text-muted mb-1" style="font-size: 0.65rem; font-weight: 700; letter-spacing: 0.5px;">Departement</p>
                    <h4 class="fw-bold mb-0" style="color: var(--primary-color);">EDU</h4>
                </div>
            </div>

        </div>
    </div>

    <div class="mb-5">
        <div id="dokumentasiSlider" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                
                <?php 
                $active_class = 'active'; // Item pertama harus diberi class 'active'
                while ($dok = mysqli_fetch_assoc($query_dokumentasi)) : 
                ?>
                <div class="carousel-item <?php echo $active_class; ?>" data-bs-interval="4000">
                    <div class="doc-banner p-4">
                        <div class="row align-items-center">
                            <div class="col-lg-5 mb-3 mb-lg-0">
                                <img src="assets/img/2025-2026/Dokumentasi/<?php echo $dok['gambar_utama']; ?>" class="doc-banner-img" onerror="this.src='https://via.placeholder.com/600x400'">
                            </div>
                            <div class="col-lg-7 d-flex flex-column flex-md-row justify-content-between align-items-md-center px-lg-4">
                                <div>
                                    <h2 class="section-title mb-2 fs-3">DOKUMENTASI <br><span>TERBARU</span></h2>
                                    <h5 class="fw-bold text-dark mb-1"><?php echo $dok['judul']; ?></h5>
                                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 mt-1"><?php echo $dok['kategori']; ?></span>
                                </div>
                                <div class="d-flex gap-2 mt-4 mt-md-0">
                                    <button class="btn-nav-slider" type="button" data-bs-target="#dokumentasiSlider" data-bs-slide="prev"><i class="bi bi-chevron-left fs-5"></i></button>
                                    <button class="btn-nav-slider" type="button" data-bs-target="#dokumentasiSlider" data-bs-slide="next"><i class="bi bi-chevron-right fs-5"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                $active_class = ''; // Kosongkan class active untuk looping selanjutnya
                endwhile; 
                ?>

            </div>
        </div>
    </div>


    <div class="article-section mb-5">
        <div class="d-flex justify-content-between align-items-end mb-4 pb-2">
            <div>
                <h2 class="section-title mb-0">GENBI JOURNAL</h2>
            </div>
            <a href="blog.php" class="btn btn-outline-teal d-none d-md-inline-block">Lihat Semua <i class="bi bi-arrow-right ms-1"></i></a>
        </div>

        <div class="row g-4 pt-2">
            <?php while ($artikel = mysqli_fetch_assoc($query_artikel)) : ?>
            <div class="col-lg-4 col-md-6">
                <div class="article-card">
                    <img src="<?php echo $artikel['gambar']; ?>" class="article-img" onerror="this.src='https://via.placeholder.com/400x250'">
                    <div class="article-body">
                        <div class="article-meta">
                            <i class="bi bi-clock ms-2"></i> <?php echo $artikel['tanggal']; ?>
                        </div>
                        
                        <h5><?php echo $artikel['judul']; ?></h5>
                        
                        <p><?php echo substr(strip_tags($artikel['isi']), 0, 100); ?>...</p>
                        
                        <a href="baca_artikel.php?id=<?php echo $artikel['id']; ?>" class="article-link mt-auto">Baca Selengkapnya <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    
</div>

<div class="chatbot-widget" id="botTrigger" onclick="toggleChat()">
    <div class="chatbot-avatar"><i class="bi bi-robot"></i></div>
    <div class="chatbot-info text-dark">
        <small class="text-muted d-block lh-sm">Tanya GenBI-Bot</small>
        <span class="fw-bold" style="font-size: 0.85rem;">Cari info beasiswa / GenBI?</span>
    </div>
</div>

<div class="chat-window d-none" id="chatWin">
    <div class="chat-header">
        <span><i class="bi bi-robot me-2"></i> Pusat Info Pintar</span>
        <button class="border-0 bg-transparent text-white" onclick="toggleChat()"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="chat-body" id="chatMsg">
        <div class="chat-bubble bot-bubble">Halo! 👋 Saya asisten pintar GenBI UIN Bandung. Silakan pilih informasi yang ingin kamu ketahui:</div>
    </div>
    <div class="chat-footer">
        <button class="q-btn" onclick="askBot('genbi')">🎓 Apa itu GenBI?</button>
        <button class="q-btn" onclick="askBot('visi')">🎯 Visi, Misi & Tujuan</button>
        <button class="q-btn" onclick="askBot('bi')">🏦 Bank Indonesia</button>
        <button class="q-btn" onclick="askBot('benefit')">🎁 Benefit Beasiswa</button>
        <button class="q-btn" onclick="askBot('syarat')">📋 Syarat & Daftar</button>
        <button class="q-btn" onclick="askBot('jadwal')">🗓️ Jadwal Pendaftaran</button>
        <button class="q-btn" onclick="askBot('berkas')">📄 Berkas Persyaratan</button>
        <button class="q-btn" onclick="askBot('seleksi')">📝 Tahapan Seleksi</button>
        <button class="q-btn" onclick="askBot('kewajiban')">🤝 Kewajiban Anggota</button>
        <button class="q-btn" onclick="askBot('tips')">✨ Tips Lolos</button>
        <button class="q-btn" onclick="askBot('faq')">❓ FAQ</button>
    </div>
</div>

<script>
// Fungsi Chatbot (Sudah ada di kodemu sebelumnya)
function toggleChat() {
    const win = document.getElementById('chatWin');
    win.classList.toggle('d-none');
}

function askBot(kategori) {
    const chatMsg = document.getElementById('chatMsg');
    chatMsg.innerHTML += '<div class="chat-bubble user-bubble">Saya ingin tanya tentang: ' + kategori + '</div>';
    
    fetch('chatbot.php', {
        method: 'POST',
        body: 'pesan=' + kategori,
        headers: {'Content-Type': 'application/x-www-form-urlencoded'}
    }).then(r => r.text()).then(data => {
        chatMsg.innerHTML += '<div class="chat-bubble bot-bubble">' + data + '</div>';
        chatMsg.scrollTop = chatMsg.scrollHeight;
    });
}

// 1. Fungsi Membatasi Video Hanya 5 Detik
document.addEventListener("DOMContentLoaded", function() {
    const heroVideo = document.getElementById("heroVideo");
    
    if (heroVideo) {
        heroVideo.addEventListener('timeupdate', function() {
            if (this.currentTime >= 5) {
                this.pause();
                this.currentTime = 0;
                this.play();
            }
        });
    }

    // 2. Efek Typing "Welcome"
    const textElement = document.getElementById("typing-text");
    const text = "✨ Welcome to Website GenBI UIN Bandung ✨";
    let i = 0;

    function typeWriter() {
        if (i < text.length) {
            textElement.innerHTML += text.charAt(i);
            i++;
            setTimeout(typeWriter, 100);
        } else {
            setTimeout(() => {
                textElement.innerHTML = "";
                i = 0;
                typeWriter();
            }, 2000);
        }
    }
    typeWriter();
});
</script>
<?php 
// 2. Panggil Footer
include 'includes/footer.php'; 
?>