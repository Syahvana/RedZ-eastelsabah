<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>purpleZ EASTEL SABAH | Pelan Internet & Pendaftaran Simcard</title>
    <!-- Tailwind CSS (Untuk rekabentuk moden & kemas) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome (Untuk ikon) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- NAVIGATION BAR -->
    <!-- NAVIGATION BAR -->
<nav class="bg-purple-900 text-white shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
        <div class="flex items-center space-x-2">
            <i class="fa-solid fa-signal text-amber-400 text-2xl"></i>
            <span class="font-bold text-xl tracking-wider"><span class="text-red-500 font-extrabold">REDZ</span> EASTEL SABAH</span>
        </div>
        <a href="https://wa.me/60108039049?text=Hai%20Redz%20Eastel,%20saya%20nak%20tanya%20pasal%20simcard" 
           target="_blank" 
           class="bg-amber-400 hover:bg-amber-500 text-purple-950 font-bold px-4 py-2 rounded-full text-sm transition duration-300 shadow">
           <i class="fa-brands fa-whatsapp mr-1 text-lg"></i> Hubungi Kami
        </a>
    </div>
</nav>
<!-- ========================================== -->
    <!-- BAHAGIAN 1: IKLAN PROMOSI (BAHAGIAN ATAS)  -->
    <!-- ========================================== -->
    <section style="background-color: #f8fafc; padding: 40px 16px;">
        <div style="max-width: 900px; margin: 0 auto; display: flex; flex-direction: column; gap: 30px;">
            
            <!-- Gambar 1 -->
            <div style="border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
                <img src="{{ asset('images/3-kelebihan-simkad.jpg') }}" alt="3 Kelebihan Simkad" style="width: 100%; height: auto; display: block;">
            </div>

            <!-- Gambar 2 -->
            <div style="border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
                <img src="{{ asset('images/bina-ecosystem.jpg') }}" alt="Bina Ecosystem" style="width: 100%; height: auto; display: block;">
            </div>

            <!-- Gambar 3 -->
            <div style="border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
                <img src="{{ asset('images/bina-inc0me-ke2.jpg') }}" alt="Bina Income Ke-2" style="width: 100%; height: auto; display: block;">
            </div>

            <!-- Gambar 4 -->
            <div style="border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
                <img src="{{ asset('images/eastel-jana-pendapatan.jpg') }}" alt="Bina Income Ke-2" style="width: 100%; height: auto; display: block;">
            </div>

            <!-- Gambar 5 -->
            <div style="border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
                <img src="{{ asset('images/semua-Plan-eastel.jpg') }}" alt="Bina Income Ke-2" style="width: 100%; height: auto; display: block;">
            </div>

        </div>
    </section>


    <!-- ========================================== -->
    <!-- BAHAGIAN 2: PILIHAN PAKEJ PLAN (DI TENGAH) -->
    <!-- ========================================== -->
    <section id="pakej" class="max-w-7xl mx-auto px-4 py-16">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Pilihan Pakej Populer</h2>
            <p class="text-gray-600">Pilih pelan yang sesuai dengan keperluan internet harian anda</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 items-center">
            
            <!-- Pakej 1: EZ35 -->
            <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-8 text-center hover:shadow-lg transition">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Pakej EZ35</h3>
                <div class="text-4xl font-extrabold text-purple-700 mb-2">RM 35 <span class="text-base font-normal text-gray-500">/bulan</span></div>
                <p class="text-gray-600 text-sm mb-6">Pilihan asas terbaik untuk penggunaan harian.</p>
                <a href="https://wa.me/60108039049?text=Saya%20nak%20daftar%20Pakej%20EZ35" target="_blank" class="block w-full py-3 bg-purple-100 text-purple-700 font-semibold rounded-xl hover:bg-purple-200 transition">Pilih Pakej</a>
            </div>

            <!-- Pakej 2: EZ50 (PALING LARIS) -->
            <div class="bg-white rounded-2xl shadow-xl border-2 border-purple-500 p-8 text-center relative transform md:-translate-y-2">
                <span class="bg-purple-600 text-white text-xs font-bold uppercase tracking-wider px-4 py-1 rounded-full absolute -top-3 left-1/2 transform -translate-x-1/2">PALING LARIS</span>
                <h3 class="text-xl font-bold text-gray-800 mb-4 mt-2">Pakej Paling Berbaloi EZ50</h3>
                <div class="text-4xl font-extrabold text-purple-700 mb-2">RM 50 <span class="text-base font-normal text-gray-500">/bulan</span></div>
                <p class="text-gray-600 text-sm mb-6">Internet tanpa had & liputan terpantas.</p>
                <a href="https://wa.me/60108039049?text=Saya%20nak%20daftar%20Pakej%20EZ50" target="_blank" class="block w-full py-3 bg-purple-600 text-white font-semibold rounded-xl hover:bg-purple-700 transition">Pilih Pakej</a>
            </div>

            <!-- Pakej 3: EZ98 -->
            <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-8 text-center hover:shadow-lg transition">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Pakej EZ98</h3>
                <div class="text-4xl font-extrabold text-purple-700 mb-2">RM 98 <span class="text-base font-normal text-gray-500">/bulan</span></div>
                <p class="text-gray-600 text-sm mb-6">Kuota maksima untuk penguna tegar & perniagaan.</p>
                <a href="https://wa.me/60108039049?text=Saya%20nak%20daftar%20Pakej%20Ultra" target="_blank" class="block w-full py-3 bg-purple-100 text-purple-700 font-semibold rounded-xl hover:bg-purple-200 transition">Pilih Pakej</a>
            </div>

        </div>
    </section>


    <!-- ========================================== -->
    <!-- BAHAGIAN 3: IKLAN PROMOSI (BAHAGIAN BAWAH) -->
    <!-- ========================================== -->
    <section style="background-color: #f8fafc; padding: 40px 16px;">
        <div style="max-width: 900px; margin: 0 auto; display: flex; flex-direction: column; gap: 30px;">

            <!-- Gambar 4 -->
            <div style="border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
                <img src="{{ asset('images/bina-kerjaya-ke2.jpg') }}" alt="Bina Kerjaya Ke-2" style="width: 100%; height: auto; display: block;">
            </div>

            <!-- Gambar 5 -->
            <div style="border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
                <img src="{{ asset('images/bonus-pencen.jpg') }}" alt="Bonus Pencen" style="width: 100%; height: auto; display: block;">
            </div>

            <!-- Gambar 6 -->
            <div style="border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
                <img src="{{ asset('images/kena-cari-orang.jpg') }}" alt="Kena Cari Orang" style="width: 100%; height: auto; display: block;">
            </div>

            <!-- Gambar 7 -->
            <div style="border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
                <img src="{{ asset('images/cara-buat-income.jpg') }}" alt="Cara Buat Income" style="width: 100%; height: auto; display: block;">
            </div>

        </div>
    </section>
    </footer>
<!-- ========================================== -->
    <!-- BUTANG TERAPUNG: BELI SIMKAD RM10 SEKARANG -->
    <!-- ========================================== -->
    <a href="https://wa.me/60108039049?text=Saya%20nak%20beli%20simkad%20RM10%20sekarang" 
       target="_blank" 
       class="floating-buy-btn">
        <!-- Ikon Simkad / WhatsApp -->
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
            <path d="M11 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h6zM5 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V2a2 2 0 0-2-2H5z"/>
            <path d="M8 14a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/>
        </svg>
        <span>Beli Simkad RM10 Sekarang</span>
    </a>

    <!-- Gaya CSS Butang Terapung -->
    <style>
        .floating-buy-btn {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 99999;
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: #ffffff !important;
            padding: 14px 22px;
            border-radius: 50px;
            font-weight: bold;
            font-size: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none !important;
            transition: all 0.3s ease;
            animation: pulse-green 2s infinite;
        }

        .floating-buy-btn:hover {
            transform: scale(1.08);
            background: linear-gradient(135deg, #128C7E, #075E54);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.4);
        }

        /* Kesan Animasi Denyutan */
        @keyframes pulse-green {
            0% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(37, 211, 102, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0);
            }
        }

        /* Penyesuaian Saiz untuk Skrin Telefon Bimbit */
        @media (max-width: 640px) {
            .floating-buy-btn {
                bottom: 15px;
                right: 50%;
                transform: translateX(50%);
                width: 90%;
                justify-content: center;
                font-size: 14px;
                padding: 12px 18px;
            }
            .floating-buy-btn:hover {
                transform: translateX(50%) scale(1.03);
            }
        }
    </style>
    <!-- ========================================== -->
    <!-- ELEMENT MUZIK LATAR BELAKANG              -->
    <!-- ========================================== -->
    <audio id="bgMusic" loop>
        <source src="{{ asset('audio/bg-music.mp3') }}" type="audio/mpeg">
        Pelayar anda tidak menyokong audio.
    </audio>

    <!-- Butang Kawalan Muzik (Terapung di Kiri Bawah) -->
    <button id="musicToggleBtn" onclick="toggleMusic()" class="floating-music-btn">
        <span id="musicIcon">🎵</span>
        <span id="musicText">Muzik: OFF</span>
    </button>

    <!-- Gaya CSS Butang Muzik -->
    <style>
        .floating-music-btn {
            position: fixed;
            bottom: 25px;
            left: 25px;
            z-index: 99999;
            background: rgba(15, 23, 42, 0.85);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 10px 18px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.25);
            backdrop-filter: blur(8px);
            transition: all 0.3s ease;
        }

        .floating-music-btn:hover {
            background: rgba(15, 23, 42, 1);
            transform: scale(1.05);
        }

        /* Penyesuaian untuk Telefon Bimbit */
        @media (max-width: 640px) {
            .floating-music-btn {
                bottom: 80px; /* Diletakkan di atas sedikit supaya tidak bertindih dengan butang WhatsApp */
                left: 15px;
                padding: 8px 14px;
                font-size: 12px;
            }
        }
    </style>

    <!-- Skrip Kawalan Muzik Autoplay -->
    <script>
        const bgMusic = document.getElementById('bgMusic');
        const musicBtn = document.getElementById('musicToggleBtn');
        const musicIcon = document.getElementById('musicIcon');
        const musicText = document.getElementById('musicText');

        // Fungsi manual On / Off
        function toggleMusic() {
            if (bgMusic.paused) {
                bgMusic.play();
                musicIcon.innerText = "🔊";
                musicText.innerText = "Muzik: ON";
            } else {
                bgMusic.pause();
                musicIcon.innerText = "🔇";
                musicText.innerText = "Muzik: OFF";
            }
        }

        // Trik memainkan muzik secara automatik pada klik pertama pengunjung di laman web
        document.addEventListener('click', function playOnFirstClick() {
            if (bgMusic.paused) {
                bgMusic.play().then(() => {
                    musicIcon.innerText = "🔊";
                    musicText.innerText = "Muzik: ON";
                }).catch(error => {
                    console.log("Autoplay dihalang oleh browser");
                });
            }
            // Buang listener selepas klik pertama
            document.removeEventListener('click', playOnFirstClick);
        });
    </script>
</body>
</html>
