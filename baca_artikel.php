<?php 
include 'includes/header.php'; 
include 'includes/navbar.php'; 

// --- DATABASE ARTIKEL DUMMY ---
$artikel = [
    1 => [
        "judul" => "Tips Cerdas Menggunakan QRIS untuk Mahasiswa",
        "kategori" => "Edukasi",
        "warna" => "primary",
        "tanggal" => "10 Februari 2025",
        "penulis" => "Divisi Kewirausahaan",
        "gambar" => "assets/img/cara bayar pakai qris.png",
        "isi" => "
            <p class='lead'>Quick Response Code Indonesian Standard (QRIS) kini menjadi standar pembayaran digital yang wajib diketahui oleh mahasiswa. Selain praktis, QRIS membantu kita mencatat pengeluaran secara otomatis.</p>
            
            <h5 class='mt-4 fw-bold'>Apa itu QRIS?</h5>
            <p>QRIS adalah standarisasi pembayaran menggunakan metode QR Code dari Bank Indonesia agar proses transaksi dengan QR Code menjadi lebih mudah, cepat, dan terjaga keamanannya. Satu QRIS bisa dipindai oleh seluruh aplikasi pembayaran (OVO, GoPay, Dana, LinkAja, Mobile Banking, dll).</p>

            <h5 class='mt-4 fw-bold'>Keuntungan Pakai QRIS:</h5>
            <ul>
                <li><strong>Higienis:</strong> Tanpa sentuhan fisik uang tunai.</li>
                <li><strong>Universal:</strong> Satu kode QR untuk semua aplikasi.</li>
                <li><strong>Aman:</strong> Diawasi langsung oleh Bank Indonesia.</li>
                <li><strong>Tercatat:</strong> Riwayat transaksi tersimpan rapi di HP.</li>
            </ul>

            <p>Jadi, mulai sekarang jangan ragu untuk menggunakan QRIS di kantin kampus, fotokopi, atau warung makan langgananmu!</p>"
    ],
    3 => [
        "judul" => "Bangga Rupiah, Wujud Bela Negara Tanpa Senjata",
        "kategori" => "Opini",
        "warna" => "warning text-dark",
        "tanggal" => "1 Februari 2025",
        "penulis" => "Acep Akmal (Ketua Umum)",
        "gambar" => "assets/img/cbp.png",
        "isi" => "
            <p class='lead'>Rupiah bukan sekadar alat tukar. Rupiah adalah simbol kedaulatan negara yang wajib kita hormati dan kita jaga. Menggunakan Rupiah di setiap transaksi di wilayah NKRI adalah bentuk bela negara.</p>

            <h5 class='mt-4 fw-bold'>Filosofi Cinta, Bangga, Paham Rupiah</h5>
            <p>Bank Indonesia terus menggaungkan kampanye CBP (Cinta, Bangga, Paham) Rupiah:</p>
            <ul>
                <li><strong>Cinta Rupiah:</strong> Mengenali filosofi uang, merawat uang fisik, dan menjaga dari uang palsu.</li>
                <li><strong>Bangga Rupiah:</strong> Menggunakannya sebagai satu-satunya alat pembayaran yang sah dan simbol pemersatu bangsa.</li>
                <li><strong>Paham Rupiah:</strong> Mengerti fungsi uang dalam perekonomian, bertransaksi bijak, dan berhemat.</li>
            </ul>

            <p>Sebagai Generasi Baru Indonesia, mari kita menjadi teladan dalam memperlakukan uang kita dengan baik. Bela negara tidak harus angkat senjata, cukup dengan bangga menggunakan produk dalam negeri dan bertransaksi menggunakan Rupiah.</p>"
    ]
];

// --- LOGIKA MENGAMBIL DATA ---
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$data = isset($artikel[$id]) ? $artikel[$id] : null;

if(!$data) {
    echo "<div class='container py-5 text-center'><h3>Artikel tidak ditemukan!</h3><a href='blog.php' class='btn btn-primary'>Kembali</a></div>";
    include 'includes/footer.php';
    exit;
}
?>

<style>
    /* Styling agar teks merata kanan-kiri */
    .article-content {
        text-align: justify;
        text-justify: inter-word;
        font-size: 1.1rem;
    }
    .share-btn {
        width: 40px; 
        height: 40px;
        transition: 0.3s;
    }
    /* Toast Notifikasi Tengah Layar */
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

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="blog.php" class="text-decoration-none text-muted mb-4 d-inline-block">
                <i class="bi bi-arrow-left"></i> Kembali ke GenBI Menulis
            </a>

            <div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
                <span class="badge bg-<?php echo $data['warna']; ?> rounded-pill px-3 py-2">
                    <?php echo $data['kategori']; ?>
                </span>
                <span class="text-muted small"><i class="bi bi-calendar3"></i> <?php echo $data['tanggal']; ?></span>
                <span class="text-muted small"><i class="bi bi-person-circle"></i> <?php echo $data['penulis']; ?></span>
            </div>

            <h1 class="fw-bold display-5 mb-4 text-dark"><?php echo $data['judul']; ?></h1>

            <img src="<?php echo $data['gambar']; ?>" class="img-fluid rounded-4 shadow-sm w-100 mb-5" alt="Gambar Artikel">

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
        
        // Tampilkan notifikasi tengah layar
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