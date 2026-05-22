<?php 
include 'includes/header.php'; 
include 'includes/navbar.php'; 
include 'koneksi.php'; // Panggil koneksi database

// --- LOGIKA MENGAMBIL DATA DARI DATABASE ---
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$query = mysqli_query($koneksi, "SELECT * FROM artikel WHERE id = $id");
$data = mysqli_fetch_assoc($query);

if(!$data) {
    echo "<div class='container py-5 text-center'>
            <h3 class='mb-4'>Artikel tidak ditemukan!</h3>
            <a href='blog.php' class='btn btn-primary rounded-pill px-4'>Kembali ke Blog</a>
          </div>";
    include 'includes/footer.php';
    exit;
}
?>

<style>
    /* Import font dari Google Fonts (Merriweather) */
    @import url('https://fonts.googleapis.com/css2?family=Merriweather:ital,wght@0,300;0,400;0,700;1,400&display=swap');

    .font-klasik {
        font-family: 'Merriweather', Georgia, serif;
    }

    .article-content {
        text-align: justify;
        text-justify: inter-word;
        font-size: 1.15rem; 
        line-height: 1.8;   
        font-family: 'Merriweather', Georgia, serif; 
        color: #333; 
    }
    
    .share-btn {
        width: 40px; 
        height: 40px;
        transition: 0.3s;
    }

    #copyMsg {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 9999;
        background-color: rgba(40, 167, 69, 0.95);
        color: white;
        padding: 15px 30px;
        border-radius: 50px;
        font-weight: bold;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        pointer-events: none;
    }
</style>

<div class="container-fluid py-5 px-4 px-lg-5">
    <div class="row justify-content-center">
        <div class="col-12">
            <a href="blog.php" class="text-decoration-none text-muted mb-4 d-inline-block">
                <i class="bi bi-arrow-left"></i> Kembali ke GenBI Menulis
            </a>

            <div class="d-flex justify-content-start align-items-center gap-3 mb-3 flex-wrap text-start">
                <span class="text-muted small"><i class="bi bi-calendar3"></i> <?php echo $data['tanggal']; ?></span>
                <span class="text-muted small"><i class="bi bi-person-circle"></i> <?php echo $data['penulis']; ?></span>
            </div>

            <h1 class="fw-normal display-5 mb-4 text-dark font-klasik" style="color: #4a4a4a !important;"><?php echo $data['judul']; ?></h1>

            <img src="<?php echo $data['gambar']; ?>" class="img-fluid rounded-4 shadow-sm w-100 mb-5" style="max-height: 600px; object-fit: cover;" alt="Gambar Artikel">

            <div class="article-content lh-lg text-secondary">
                <?php echo $data['isi']; ?>
            </div>

            <div class="mt-5 pt-4 border-top text-center"> 
                <h6 class="fw-bold mb-3">Bagikan Artikel:</h6>
                
                <div class="d-flex flex-wrap gap-2 justify-content-center"> 
                    <?php 
                    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
                    $actual_link = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
                    $share_url = urlencode($actual_link); 
                    $share_text = urlencode("Baca artikel menarik dari GenBI UIN Bandung: " . $data['judul']);
                    ?>

                    <a href="https://api.whatsapp.com/send?text=<?php echo $share_text . '%20' . $share_url; ?>" 
                       target="_blank" class="btn btn-outline-success rounded-circle d-flex align-items-center justify-content-center share-btn">
                        <i class="bi bi-whatsapp"></i>
                    </a>

                    <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $share_url; ?>" 
                       target="_blank" class="btn btn-outline-primary rounded-circle d-flex align-items-center justify-content-center share-btn">
                        <i class="bi bi-linkedin"></i>
                    </a>

                    <a href="https://twitter.com/intent/tweet?text=<?php echo $share_text; ?>&url=<?php echo $share_url; ?>" 
                       target="_blank" class="btn btn-outline-dark rounded-circle d-flex align-items-center justify-content-center share-btn">
                        <i class="bi bi-twitter-x"></i>
                    </a>

                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $share_url; ?>" 
                       target="_blank" class="btn btn-outline-primary rounded-circle d-flex align-items-center justify-content-center share-btn">
                        <i class="bi bi-facebook"></i>
                    </a>

                    <button onclick="copyToClipboard()" id="btnCopy" class="btn btn-outline-secondary rounded-circle d-flex align-items-center justify-content-center share-btn">
                        <i class="bi bi-link-45deg"></i>
                    </button>
                </div>

                <div id="copyMsg" class="d-none">
                    <i class="bi bi-check-circle-fill me-2"></i> Link berhasil disalin!
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(() => {
        const msg = document.getElementById('copyMsg');
        const btn = document.getElementById('btnCopy');
        
        msg.classList.remove('d-none');
        
        if(btn) {
            btn.classList.replace('btn-outline-secondary', 'btn-success');
            btn.classList.add('text-white');
        }

        setTimeout(() => {
            msg.classList.add('d-none');
            if(btn) {
                btn.classList.replace('btn-success', 'btn-outline-secondary');
                btn.classList.remove('text-white');
            }
        }, 2000);
    });
}
</script>

<?php include 'includes/footer.php'; ?>