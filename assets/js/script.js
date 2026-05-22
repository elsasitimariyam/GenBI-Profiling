// Fungsi untuk membuka & menutup jendela chat
function toggleChat() {
    const win = document.getElementById('chatWin');
    const trig = document.getElementById('botTrigger');
    win.classList.toggle('d-none');
    trig.classList.toggle('d-none');
}

// Fungsi untuk memilih pertanyaan dan memberikan jawaban otomatis
function askBot(topic) {
    const chat = document.getElementById('chatMsg');
    let q = "", a = "";

    if(topic === 'genbi') { 
        q = "Apa itu GenBI?"; 
        a = "GenBI (Generasi Baru Indonesia) adalah komunitas mahasiswa penerima beasiswa Bank Indonesia. Kami berperan aktif sebagai Front Liner, Agent of Change, dan Future Leader di tengah masyarakat."; 
    }
    else if(topic === 'bi') { 
        q = "Apa peran Bank Indonesia?"; 
        a = "Bank Indonesia adalah Bank Sentral Republik Indonesia yang membina GenBI untuk membantu mengkomunikasikan kebijakan BI (seperti QRIS & CBP Rupiah) ke masyarakat luas."; 
    }
    else if(topic === 'benefit') { 
        q = "Apa saja benefit beasiswa BI?"; 
        a = "Banyak banget! Selain dana dukungan pendidikan per semester, kamu akan dapat pelatihan leadership, capacity building tingkat nasional, dan relasi mahasiswa se-Indonesia."; 
    }
    else if(topic === 'syarat') { 
        q = "Bagaimana syarat dan cara daftarnya?"; 
        a = "Syarat umum: IPK min 3.00, mhs semester 3/5, membuat Motivation Letter & CV, rekomendasi fakultas. Pendaftaran dibuka tiap awal tahun (Februari-Maret) melalui seleksi berkas lalu wawancara."; 
    }
    else if(topic === 'faq') { 
        q = "Ada info lainnya?"; 
        a = "Untuk pertanyaan lebih spesifik, silakan kunjungi menu <b>FAQ</b> di website ini, atau langsung hubungi admin kami melalui DM Instagram <b>@genbi_uinbandung</b> ya!"; 
    }

    // Menampilkan pesan pengguna
    chat.innerHTML += `<div class="chat-bubble user-bubble">${q}</div>`;
    chat.scrollTop = chat.scrollHeight; // Auto scroll ke bawah

    // Menampilkan pesan bot setelah jeda 0.6 detik (efek berpikir)
    setTimeout(() => {
        chat.innerHTML += `<div class="chat-bubble bot-bubble">${a}</div>`;
        chat.scrollTop = chat.scrollHeight; // Auto scroll ke bawah lagi
    }, 600);
}

/* ==============================================
   PLAYLIST VIDEO BACKGROUND HERO SECTION
   ============================================== */
const heroVideo = document.getElementById('heroVideo');

// Pastikan jalur file video (video1.mp4, video2.mp4, dll) sudah ada di folder komputermu
const videoPlaylist = [
    'assets/video/raker.mp4',
    'assets/video/semua.mp4',
    'assets/video/youthfest.mp4'
];

let currentVideoIndex = 0;

document.addEventListener("DOMContentLoaded", function() {
    const video = document.getElementById('heroVideo');
    
    setTimeout(function() {
        video.classList.add('video-hidden'); // Buat video transparan
        setTimeout(() => video.pause(), 1000); // Matikan pemutaran video setelah benar-benar tidak terlihat
    }, 5000); // 5000 ms = 5 detik
});

        // Kalau sudah sampai akhir, ulang lagi dari awal (index 0)
        if (currentVideoIndex >= videoPlaylist.length) {
            currentVideoIndex = 0; 
        }
        
        // Ganti file sumber videonya
        heroVideo.src = videoPlaylist[currentVideoIndex];
        
        // Mainkan video yang baru
        heroVideo.play();
    });
}

<script>
function gantiPeriode(periode) {
    fetch('get_pengurus.php?periode=' + periode)
        .then(response => response.text())
        .then(data => {
            // Mengganti isi area-pengurus dengan data baru tanpa reload
            document.getElementById('area-pengurus').innerHTML = data;
        });
}
</script>

