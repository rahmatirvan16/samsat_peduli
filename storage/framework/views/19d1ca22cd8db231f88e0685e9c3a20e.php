<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Samsat Peduli - Donasi Pajak Kendaraan untuk Disabilitas</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        body { font-family: 'Figtree', sans-serif; }
        .hero-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 30%, #2563eb 50%, #3b82f6 70%, #fbbf24 100%);
        }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .card-hover { transition: all 0.3s ease; }
        #peta-jemput { height: 480px; width: 100%; border-radius: 0.75rem; }
        /* Fix: Tailwind preflight sets max-width:100% dan display:block pada img
           yang merusak tile positioning Leaflet */
        .leaflet-container img.leaflet-tile,
        .leaflet-tile-container img,
        .leaflet-container img {
            max-width: none !important;
            display: inline-block !important;
        }
        .leaflet-container {
            z-index: 1;
        }
    </style>
</head>
<body class="bg-white text-gray-900 antialiased">

    <!-- Navbar -->
    <nav class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-700 text-white flex items-center justify-center font-bold text-sm">SP</div>
                    <span class="text-xl font-bold text-gray-900">Samsat Peduli</span>
                </div>
                <div class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-600">
                    <a href="#peta" class="hover:text-gray-900 transition">Peta Lokasi</a>
                    <a href="#galeri" class="hover:text-gray-900 transition">Galeri</a>
                    <a href="#faq" class="hover:text-gray-900 transition">FAQ</a>
                </div>
                <div class="flex items-center gap-3">
                    <a href="<?php echo e(route('login')); ?>" class="text-sm font-medium text-gray-700 hover:text-gray-900 px-4 py-2 rounded-lg hover:bg-gray-100 transition">Masuk</a>
                    <a href="<?php echo e(route('register')); ?>" class="text-sm font-medium text-white bg-blue-700 hover:bg-blue-600 px-5 py-2.5 rounded-lg transition">Daftar</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient pt-32 pb-20 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="inline-flex items-center gap-2 bg-white/10 rounded-full px-4 py-1.5 text-sm mb-6">
                        <span class="w-2 h-2 bg-amber-400 rounded-full animate-pulse"></span>
                        Program CSR Samsat Aceh
                    </div>
                    <h1 class="text-4xl md:text-5xl font-extrabold leading-tight mb-6">
                        Samsat Peduli untuk Wajib Pajak <span class="text-amber-300">Disabilitas</span>
                    </h1>
                    <p class="text-lg text-gray-300 mb-8 leading-relaxed">
                        Program donasi Corporate Social Responsibility (CSR) untuk membantu wajib pajak penyandang disabilitas dalam pembayaran pajak kendaraan bermotor validasi Sistem Informasi Rehabilitasi Sosial (SIREHSOS).
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="<?php echo e(route('register')); ?>" class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-500 text-blue-900 px-8 py-3.5 rounded-xl font-semibold transition text-base">
                            Daftar Sekarang
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        <a href="#peta" class="inline-flex items-center gap-2 border border-white/30 hover:bg-white/10 text-white px-8 py-3.5 rounded-xl font-semibold transition text-base">
                            Lihat Peta Lokasi
                        </a>
                    </div>
                </div>
                <div class="hidden md:grid grid-cols-2 gap-4">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/10">
                        <div class="text-3xl font-bold text-amber-300 mb-1">6</div>
                        <div class="text-sm text-gray-300">Galeri Donasi</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/10 mt-8">
                        <div class="text-3xl font-bold text-blue-400 mb-1">100%</div>
                        <div class="text-sm text-gray-300">Digital & Terintegrasi</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/10">
                        <div class="text-3xl font-bold text-amber-400 mb-1">CSR</div>
                        <div class="text-sm text-gray-300">Donasi Perusahaan</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/10 mt-8">
                        <div class="text-3xl font-bold text-purple-400 mb-1">SIREHSOS</div>
                        <div class="text-sm text-gray-300">Validasi</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Peta Lokasi Jemput/Antar -->
    <section id="peta" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-10">
                <h2 class="text-3xl font-bold text-gray-900 mb-3">Peta Lokasi Jemput & Antar</h2>
                <p class="text-gray-600 text-lg">Titik-titik permintaan jemput dan antar dokumen aktif dari wajib pajak</p>
            </div>

            
            <div class="flex flex-wrap justify-center gap-6 mb-6 text-sm">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="18" viewBox="0 0 32 40"><path d="M16 0C9.373 0 4 5.373 4 12c0 9 12 28 12 28S28 21 28 12C28 5.373 22.627 0 16 0z" fill="#ca8a04" stroke="#fff" stroke-width="1.5"/><circle cx="16" cy="12" r="5" fill="#fff" opacity="0.9"/></svg>
                    <span class="text-gray-600">Menunggu</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="18" viewBox="0 0 32 40"><path d="M16 0C9.373 0 4 5.373 4 12c0 9 12 28 12 28S28 21 28 12C28 5.373 22.627 0 16 0z" fill="#1d4ed8" stroke="#fff" stroke-width="1.5"/><circle cx="16" cy="12" r="5" fill="#fff" opacity="0.9"/></svg>
                    <span class="text-gray-600">Dijadwalkan</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="18" viewBox="0 0 32 40"><path d="M16 0C9.373 0 4 5.373 4 12c0 9 12 28 12 28S28 21 28 12C28 5.373 22.627 0 16 0z" fill="#4338ca" stroke="#fff" stroke-width="1.5"/><circle cx="16" cy="12" r="5" fill="#fff" opacity="0.9"/></svg>
                    <span class="text-gray-600">Dalam Perjalanan</span>
                </div>
            </div>

            
            <div class="text-center mb-6">
                <span class="inline-flex items-center gap-2 bg-white border border-gray-200 rounded-full px-4 py-1.5 text-sm text-gray-600 shadow-sm">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    <?php echo e($lokasiJemput->count()); ?> titik lokasi aktif
                </span>
            </div>

            
            <div id="peta-jemput" class="border border-gray-200 shadow-sm"></div>

            <?php if($lokasiJemput->isEmpty()): ?>
                <p class="text-center text-sm text-gray-400 mt-4">Belum ada permintaan jemput/antar yang memiliki data koordinat.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Galeri Donasi CSR Section -->
    <section id="galeri" class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Galeri Donasi CSR</h2>
                <p class="text-gray-600 text-lg">Dokumentasi kepedulian perusahaan terhadap wajib pajak penyandang disabilitas</p>
            </div>
            <?php if($galeris->count() > 0): ?>
            <div class="grid md:grid-cols-3 gap-6">
                <?php $__currentLoopData = $galeris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $galeri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 card-hover">
                    <?php if($galeri->gambar_path): ?>
                        <div class="h-48 overflow-hidden">
                            <img src="<?php echo e(Storage::url($galeri->gambar_path)); ?>" alt="<?php echo e($galeri->judul); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        </div>
                    <?php else: ?>
                        <div class="h-48 bg-gradient-to-br <?php echo e($galeri->gradient_from); ?> <?php echo e($galeri->gradient_to); ?> flex items-center justify-center">
                            <svg class="w-16 h-16 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    <?php endif; ?>
                    <div class="p-5">
                        <h3 class="font-bold text-gray-900 mb-1"><?php echo e($galeri->judul); ?></h3>
                        <?php if($galeri->sub_judul): ?>
                            <p class="text-xs text-blue-600 font-medium mb-2"><?php echo e($galeri->sub_judul); ?></p>
                        <?php endif; ?>
                        <p class="text-sm text-gray-600"><?php echo e($galeri->deskripsi); ?></p>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php else: ?>
            <div class="text-center py-12 text-gray-400">
                <p>Belum ada galeri donasi.</p>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="py-20 bg-gray-50">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Pertanyaan Umum</h2>
            </div>
            <div class="space-y-4" x-data="{ open: null }">
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <button @click="open = open === 1 ? null : 1" class="w-full flex justify-between items-center p-5 text-left">
                        <span class="font-semibold text-gray-900">Siapa yang bisa mendaftar sebagai Wajib Pajak?</span>
                        <svg class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': open === 1 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open === 1" x-collapse>
                        <p class="px-5 pb-5 text-gray-600 text-sm">Wajib pajak yang merupakan penyandang disabilitas (fisik, netra, rungu, wicara, mental, atau berbagai) dan memiliki kendaraan bermotor yang terdaftar di Aceh.</p>
                    </div>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <button @click="open = open === 2 ? null : 2" class="w-full flex justify-between items-center p-5 text-left">
                        <span class="font-semibold text-gray-900">Apa itu donasi CSR?</span>
                        <svg class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': open === 2 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open === 2" x-collapse>
                        <p class="px-5 pb-5 text-gray-600 text-sm">Donasi CSR adalah kontribusi dari perusahaan sebagai bentuk tanggung jawab sosial untuk membantu menutup biaya pajak kendaraan bermotor milik wajib pajak penyandang disabilitas.</p>
                    </div>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <button @click="open = open === 3 ? null : 3" class="w-full flex justify-between items-center p-5 text-left">
                        <span class="font-semibold text-gray-900">Apa itu layanan Jemput &amp; Antar?</span>
                        <svg class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': open === 3 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open === 3" x-collapse>
                        <p class="px-5 pb-5 text-gray-600 text-sm">Layanan Jemput &amp; Antar adalah fasilitas untuk menjemput notice pajak lama dan mengantarkan notice baru ke alamat wajib pajak, khusus bagi WP yang telah melunasi pajaknya.</p>
                    </div>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <button @click="open = open === 4 ? null : 4" class="w-full flex justify-between items-center p-5 text-left">
                        <span class="font-semibold text-gray-900">Apa itu SIREHSOS?</span>
                        <svg class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': open === 4 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open === 4" x-collapse>
                        <p class="px-5 pb-5 text-gray-600 text-sm">SIREHSOS adalah Sistem Informasi Rehabilitasi Sosial yang digunakan untuk memverifikasi dan mencatat data penyandang disabilitas secara resmi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 hero-gradient text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold mb-4">Siap Bergabung dengan Samsat Peduli?</h2>
            <p class="text-lg text-gray-300 mb-8">Daftarkan diri Anda dan dapatkan bantuan pembayaran pajak kendaraan bermotor.</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="<?php echo e(route('register')); ?>" class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-500 text-blue-900 px-8 py-3.5 rounded-xl font-semibold transition text-base">
                    Daftar Sekarang
                </a>
                <a href="<?php echo e(route('login')); ?>" class="inline-flex items-center gap-2 border border-white/30 hover:bg-white/10 text-white px-8 py-3.5 rounded-xl font-semibold transition text-base">
                    Sudah Punya Akun
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-8 mb-8">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-amber-400 text-blue-900 flex items-center justify-center font-bold text-sm">SP</div>
                        <span class="text-xl font-bold text-white">Samsat Peduli</span>
                    </div>
                    <p class="text-sm leading-relaxed">Sistem informasi donasi pajak kendaraan bermotor untuk wajib pajak penyandang disabilitas di Aceh.</p>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-4">Navigasi</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#peta" class="hover:text-white transition">Peta Lokasi</a></li>
                        <li><a href="#galeri" class="hover:text-white transition">Galeri</a></li>
                        <li><a href="#faq" class="hover:text-white transition">FAQ</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-4">Kontak</h4>
                    <ul class="space-y-2 text-sm">
                        <li>Samsat Aceh Besar</li>
                        <li>Jl. Rel Kereta Api Lama, Lambaro</li>
                        <li>uptdiiacehbesar@gmail.com</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 text-center text-sm">
                <p>&copy; <?php echo e(date('Y')); ?> Samsat Peduli. Hak cipta dilindungi. &nbsp;·&nbsp; v<?php echo e(config('app.version')); ?></p>
            </div>
        </div>
    </footer>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
    (function () {
        // Koordinat pusat: Samsat Aceh Besar (Lambaro)
        var defaultCenter = [5.5068, 95.3575];
        var defaultZoom  = 12;

        var map = L.map('peta-jemput').setView(defaultCenter, defaultZoom);

        // Tile layer OpenStreetMap (gratis, tanpa API key)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            maxZoom: 19,
        }).addTo(map);

        // Warna pin per status
        var warna = {
            pending:          '#ca8a04',
            dijadwalkan:      '#1d4ed8',
            dalam_perjalanan: '#4338ca',
        };

        var labelStatus = {
            pending:          'Menunggu',
            dijadwalkan:      'Dijadwalkan',
            dalam_perjalanan: 'Dalam Perjalanan',
        };

        var labelTipe = {
            jemput_notice_lama: 'Jemput Notice Lama',
            antar_notice_baru:  'Antar Notice Baru',
        };

        function buatPinIcon(color) {
            var svg = '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="40" viewBox="0 0 32 40">' +
                '<path d="M16 0C9.373 0 4 5.373 4 12c0 9 12 28 12 28S28 21 28 12C28 5.373 22.627 0 16 0z" fill="' + color + '" stroke="#fff" stroke-width="1.5"/>' +
                '<circle cx="16" cy="12" r="5" fill="#fff" opacity="0.9"/>' +
                '</svg>';
            return L.divIcon({
                html: svg,
                className: '',
                iconSize:   [32, 40],
                iconAnchor: [16, 40],
                popupAnchor:[0, -38],
            });
        }

        // Data dari Laravel (PHP → JSON)
        var titik = <?php echo json_encode($lokasiJemput, 15, 512) ?>;

        titik.forEach(function (item) {
            var lat = parseFloat(item.latitude);
            var lng = parseFloat(item.longitude);
            if (isNaN(lat) || isNaN(lng)) return;

            var color = warna[item.status] || '#6b7280';
            var icon  = buatPinIcon(color);

            var marker = L.marker([lat, lng], { icon: icon }).addTo(map);

            marker.bindPopup(
                '<div style="min-width:180px;font-size:13px;line-height:1.6">' +
                '<b>' + (labelTipe[item.tipe] || item.tipe) + '</b><br>' +
                '<span style="color:#6b7280">Status:</span> ' + (labelStatus[item.status] || item.status) + '<br>' +
                '<span style="color:#6b7280">Alamat:</span> ' + item.alamat +
                '</div>'
            );
        });

        // Jika ada titik, sesuaikan zoom agar semua terlihat
        if (titik.length > 0) {
            var bounds = titik
                .filter(function (i) { return i.latitude && i.longitude; })
                .map(function (i) { return [parseFloat(i.latitude), parseFloat(i.longitude)]; });

            if (bounds.length > 0) {
                map.fitBounds(bounds, { padding: [40, 40], maxZoom: 15 });
            }
        }
    })();
    </script>

</body>
</html>
<?php /**PATH /var/www/html/resources/views/welcome.blade.php ENDPATH**/ ?>