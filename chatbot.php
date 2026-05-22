<?php
include 'koneksi.php';

// PERBAIKAN: Gunakan isset() untuk mencegah error "Undefined array key"
$pesan = isset($_POST['pesan']) ? strtolower(trim($_POST['pesan'])) : '';

// =====================================================
// CHATBOT GENBI UIN BANDUNG - PUSAT INFO PINTAR
// =====================================================

// --- TAHAPAN SELEKSI (tombol: 'seleksi') ---
if ($pesan === 'seleksi' || strpos($pesan, 'tahapan') !== false || strpos($pesan, 'tes') !== false || strpos($pesan, 'wawancara') !== false) {
    echo "📝 <strong>Tahapan Seleksi Beasiswa Bank Indonesia:</strong><br><br>
    Seleksi biasanya terdiri dari 2 tahap utama:<br><br>
    1️⃣ <strong>Seleksi Administrasi (Berkas):</strong> Dilakukan oleh pihak kampus (Kemahasiswaan/Fakultas). Pastikan semua dokumen lengkap, sesuai format, dan IPK memenuhi syarat minimal.<br><br>
    2️⃣ <strong>Seleksi Wawancara:</strong> Jika lolos seleksi berkas, kamu akan diwawancarai langsung oleh perwakilan pihak Bank Indonesia. Persiapkan dirimu untuk menjawab seputar motivasi pribadi, pengetahuan tentang kebanksentralan (BI), dan rencana kontribusimu di GenBI! 🎯";
}

// --- BERKAS PERSYARATAN (tombol: 'berkas') ---
elseif ($pesan === 'berkas' || strpos($pesan, 'dokumen') !== false || strpos($pesan, 'lampiran') !== false || strpos($pesan, 'persiapan') !== false) {
    echo "📄 <strong>Dokumen & Berkas yang Biasanya Dibutuhkan:</strong><br><br>
    • Biodata diri (Form A.1 yang disediakan BI)<br>
    • Fotokopi KTP dan KTM yang masih berlaku<br>
    • Transkrip Nilai terbaru (IPK min. 3.00)<br>
    • Surat Rekomendasi dari tokoh akademik (Dosen Pembimbing Akademik / Dekan)<br>
    • Motivation Letter / Personal Statement (dalam Bahasa Indonesia)<br>
    • Surat Pernyataan tidak sedang menerima beasiswa dari instansi lain<br>
    • Fotokopi sertifikat prestasi akademik/non-akademik (opsional tapi sangat disarankan) 🏆<br><br>
    <em>*Catatan: Syarat spesifik bisa menyesuaikan kebijakan rektorat kemahasiswaan UIN Bandung.</em>";
}

// --- KEWAJIBAN PENERIMA BEASISWA (tombol: 'kewajiban') ---
elseif ($pesan === 'kewajiban' || strpos($pesan, 'tugas') !== false || strpos($pesan, 'syarat perpanjang') !== false || strpos($pesan, 'aturan') !== false) {
    echo "🤝 <strong>Kewajiban Penerima Beasiswa BI (Anggota GenBI):</strong><br><br>
    Setelah dinyatakan lolos, kamu resmi menjadi anggota GenBI dan diwajibkan untuk:<br><br>
    ✅ <strong>Menjaga Akademik:</strong> Mempertahankan IPK minimal 3.00 di setiap semesternya.<br>
    ✅ <strong>Aktif Berorganisasi:</strong> Ikut serta dalam kepengurusan dan kegiatan komunitas GenBI (sosial, pendidikan, lingkungan, dll).<br>
    ✅ <strong>Menjadi Frontliners BI:</strong> Membantu mengomunikasikan kebijakan Bank Indonesia ke masyarakat luas (seperti edukasi QRIS, Cinta Bangga Paham Rupiah).<br>
    ✅ <strong>Eksklusivitas Beasiswa:</strong> Tidak menerima beasiswa dari instansi pemerintah/swasta lain selama menjadi penerima beasiswa BI.";
}

// --- JADWAL PENDAFTARAN (tombol: 'jadwal') ---
elseif ($pesan === 'jadwal' || strpos($pesan, 'kapan buka') !== false || strpos($pesan, 'waktu daftar') !== false || strpos($pesan, 'pembukaan') !== false) {
    echo "🗓️ <strong>Jadwal Pendaftaran Beasiswa:</strong><br><br>
    Pendaftaran Beasiswa Bank Indonesia biasanya dibuka <strong>setahun sekali</strong>, umumnya bertepatan pada <strong>Semester Genap (sekitar bulan Februari - April)</strong>.<br><br>
    Pastikan kamu rajin memantau papan pengumuman/website <strong>Bagian Kemahasiswaan UIN Sunan Gunung Djati Bandung</strong> dan pastinya Instagram resmi kita di <strong>@genbi_uinbandung</strong> agar tidak ketinggalan info resminya! 🚀";
}

// --- TIPS LOLOS (tombol: 'tips') ---
elseif ($pesan === 'tips' || strpos($pesan, 'tips') !== false || strpos($pesan, 'lolos') !== false || strpos($pesan, 'saran') !== false) {
    echo "✨ <strong>Tips Lolos Beasiswa Bank Indonesia:</strong><br><br>
    1️⃣ Jaga IPK di atas <strong>3.00</strong> sejak semester awal<br>
    2️⃣ Aktif berorganisasi di kampus (UKM, BEM, Himpunan)<br>
    3️⃣ Kumpulkan prestasi akademik & non-akademik<br>
    4️⃣ Tulis esai motivasi (Motivation Letter) yang autentik & spesifik<br>
    5️⃣ Tunjukkan rencana kontribusi nyata ke masyarakat jika terpilih<br>
    6️⃣ Latih kemampuan public speaking untuk wawancara<br>
    7️⃣ Pahami visi, misi, & tujuan GenBI serta kebijakan Bank Indonesia (seperti QRIS & CBP Rupiah) sebelum wawancara 💪";
}

// --- APA ITU GENBI (tombol: 'genbi') ---
elseif ($pesan === 'genbi' || strpos($pesan, 'apa itu genbi') !== false || strpos($pesan, 'pengertian genbi') !== false || strpos($pesan, 'tentang genbi') !== false) {
    echo "🎓 <strong>GenBI (Generasi Baru Indonesia)</strong> adalah komunitas mahasiswa penerima beasiswa Bank Indonesia yang berdiri sejak <strong>11 November 2011</strong>.<br><br>
    Ketik <strong>Visi Misi</strong> atau <strong>Tujuan</strong> untuk mengetahui lebih lanjut tentang arah gerak dan tujuan komunitas GenBI!";
}

// --- BANK INDONESIA (tombol: 'bi') ---
elseif ($pesan === 'bi' || strpos($pesan, 'bank indonesia') !== false || strpos($pesan, 'tentang bi') !== false) {
    echo "🏦 <strong>Bank Indonesia (BI)</strong> adalah bank sentral Republik Indonesia yang didirikan pada <strong>1 Juli 1953</strong>.<br><br>
    <strong>3 Tugas Utama BI:</strong><br>
    📊 Menjaga <strong>stabilitas nilai Rupiah</strong><br>
    🏦 Mengatur kelancaran <strong>sistem pembayaran</strong><br>
    💹 Menjaga <strong>stabilitas sistem keuangan</strong><br><br>
    BI juga memiliki program beasiswa <strong>GenBI</strong> untuk mendukung generasi muda Indonesia berprestasi! 🌟";
}

// --- BENEFIT BEASISWA (tombol: 'benefit') ---
elseif ($pesan === 'benefit' || strpos($pesan, 'benefit') !== false || strpos($pesan, 'keuntungan') !== false || strpos($pesan, 'manfaat') !== false) {
    echo "🎁 <strong>Benefit Beasiswa Bank Indonesia:</strong><br><br>
    💰 Dana beasiswa bulanan untuk menunjang studi (±Rp 1.000.000/bulan)<br>
    🎓 Berbagai pelatihan kepemimpinan (Leadership Camp) & pengembangan diri<br>
    🌐 Networking nasional sesama penerima beasiswa BI se-Indonesia<br>
    🤝 Kesempatan mengabdi langsung kepada masyarakat lewat program kerja GenBI<br>
    ✈️ Undangan event & program nasional Bank Indonesia";
}

// --- SYARAT & CARA DAFTAR (tombol: 'syarat') ---
elseif ($pesan === 'syarat' || strpos($pesan, 'syarat') !== false || strpos($pesan, 'cara daftar') !== false || strpos($pesan, 'mendaftar') !== false || strpos($pesan, 'pendaftaran') !== false) {
    echo "📋 <strong>Syarat Umum Beasiswa Bank Indonesia:</strong><br><br>
    ✅ Mahasiswa aktif jenjang S1 (terbuka juga untuk D3/D4 di beberapa PT mitra)<br>
    ✅ Telah menyelesaikan sekurang-kurangnya 3 (tiga) semester (berada di semester 4 saat mendaftar)<br>
    ✅ Usia maksimal 23 tahun atau belum berusia 24 tahun saat ditetapkan sebagai penerima<br>
    ✅ IPK minimal <strong>3.00</strong> (skala 4.00)<br>
    ✅ Tidak sedang menerima beasiswa dari instansi pemerintah/swasta lain<br>
    ✅ Memiliki minat dan pengalaman berorganisasi<br>
    ✅ Bersedia berperan aktif di komunitas GenBI<br><br>
    📌 <em>Cek 'berkas' untuk mengetahui dokumen apa saja yang perlu disiapkan!</em>";
}

// --- FAQ (tombol: 'faq') ---
elseif ($pesan === 'faq' || strpos($pesan, 'faq') !== false || strpos($pesan, 'pertanyaan') !== false) {
    echo "❓ <strong>FAQ Beasiswa Bank Indonesia:</strong><br><br>
    <strong>Q: Berapa lama durasi penerimaan beasiswa?</strong><br>
    A: Beasiswa diberikan selama 2 semester (1 tahun). Bisa diperpanjang maksimal hingga 4 semester jika prestasimu tetap terjaga dan lolos evaluasi.<br><br>
    <strong>Q: Mahasiswa semester berapa saja yang boleh daftar?</strong><br>
    A: Biasanya diperuntukkan bagi mahasiswa yang sedang berada di semester 4 atau 6 (telah menyelesaikan minimal 3 semester & maksimal 6 semester).<br><br>
    <strong>Q: Boleh double beasiswa?</strong><br>
    A: Tidak boleh. Kamu harus memilih salah satu jika sedang menerima beasiswa lain.<br><br>
    <strong>Q: Apa bedanya GenBI dengan beasiswa lain?</strong><br>
    A: Di GenBI, kamu tidak hanya menerima dana beasiswa, tapi masuk ke dalam komunitas aktif yang memiliki program kerja, pengabdian masyarakat, dan akses langsung ke pelatihan dari Bank Indonesia! 🚀";
}

// --- VISI, MISI & TUJUAN ---
elseif (strpos($pesan, 'visi') !== false || strpos($pesan, 'misi') !== false || strpos($pesan, 'tujuan') !== false) {
    echo "🎯 <strong>Visi GenBI yaitu sebagai berikut:</strong><br>
    Menjadikan kaum muda Indonesia sebagai generasi yang kompeten dalam berbagai bidang keilmuan serta dapat membawa perubahan positif dan menjadi inspirasi bagi bangsa dan negara.<br><br>
    🚀 <strong>Misi GenBI yaitu sebagai berikut:</strong><br>
    a. Menggagas berbagai kegiatan pemberdayaan masyarakat untuk Indonesia yang lebih baik (INITIATE)<br>
    b. Menjadi garda terdepan dalam melakukan aksi nyata untuk pembangunan bangsa (ACT)<br>
    c. Peduli dan berkontribusi untuk pemberdayaan masyarakat (SHARE)<br>
    d. Berbagi inspirasi dan motivasi untuk menjadi energi bagi negeri (INSPIRE)<br><br>
    🌟 <strong>Tujuan GenBI yaitu menjadikan anggota GenBI sebagai:</strong><br>
    a. <strong>Frontliners Bank Indonesia</strong> (mengkomunikasikan kelembagaan dan berbagai kebijakan Bank Indonesia kepada sesama mahasiswa dan masyarakat umum)<br>
    b. <strong>Change Agents</strong> (menjadi agen perubahan dan role model di kalangan pelajar, mahasiswa, dan masyarakat)<br>
    c. <strong>Future Leaders</strong> (menjadi pemimpin masa depan di berbagai bidang dan tingkatan)";
}

// --- SEJARAH ---
elseif (strpos($pesan, 'sejarah') !== false || strpos($pesan, 'berdiri') !== false || strpos($pesan, 'kapan') !== false) {
    echo "📅 GenBI resmi berdiri pada <strong>11 November 2011</strong>. Dibentuk oleh Bank Indonesia sebagai wadah pembinaan penerima beasiswa BI dari berbagai perguruan tinggi se-Indonesia, termasuk <strong>UIN Sunan Gunung Djati Bandung</strong>.";
}

// --- QRIS ---
elseif (strpos($pesan, 'qris') !== false || strpos($pesan, 'bayar') !== false) {
    echo "📱 <strong>QRIS</strong> (Quick Response Code Indonesian Standard) adalah standar kode QR nasional dari Bank Indonesia untuk pembayaran digital. Satu kode QR bisa dibaca oleh semua aplikasi pembayaran (M-Banking, GoPay, OVO, Dana, ShopeePay, dll). Cepat, Mudah, Murah, Aman, dan Andal (CeMuMuAH)! 💳";
}

// --- RUPIAH ---
elseif (strpos($pesan, 'rupiah') !== false || strpos($pesan, 'uang') !== false) {
    echo "💴 <strong>Rupiah (Rp)</strong> adalah satu-satunya mata uang sah di wilayah Negara Kesatuan Republik Indonesia yang diterbitkan oleh Bank Indonesia.<br><br>
    💡 Ayo terapkan <strong>Cinta, Bangga, Paham (CBP) Rupiah</strong>! Kenali keaslian uang dengan <strong>3D</strong>: <strong>D</strong>ilihat – <strong>D</strong>iraba – <strong>D</strong>iterawang.";
}

// --- KONTAK ---
elseif (strpos($pesan, 'kontak') !== false || strpos($pesan, 'instagram') !== false || strpos($pesan, 'sosmed') !== false || strpos($pesan, 'hubungi') !== false) {
    echo "📲 <strong>Kontak & Media Sosial GenBI UIN Bandung:</strong><br><br>
    📸 Instagram: <strong>@genbi_uinbandung</strong><br>
    🌐 Website GenBI: <strong>genbiuinbandung.com</strong><br>
    🏦 Website BI: <strong>bi.go.id</strong><br>
    📧 Atau hubungi bagian Kemahasiswaan UIN Bandung untuk info administratif kampus.";
}

// --- FALLBACK (Jika pesan tidak dikenali) ---
else {
    echo "👋 Halo! Saya asisten pintar GenBI UIN Bandung.<br><br>
    Pilih topik di bawah atau ketik pertanyaanmu seputar Beasiswa Bank Indonesia:<br>
    🔹 Apa itu GenBI & Sejarahnya<br>
    🔹 Visi, Misi & Tujuan GenBI<br>
    🔹 Syarat & Cara Mendaftar Beasiswa<br>
    🔹 Benefit Penerima Beasiswa BI<br>
    🔹 Berkas Persyaratan & Jadwal Buka<br>
    🔹 Tahapan Seleksi Beasiswa<br>
    🔹 Kewajiban Anggota GenBI<br>
    🔹 Tips Lolos Seleksi 😊";
}
?>