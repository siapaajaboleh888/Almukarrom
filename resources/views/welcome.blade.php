<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap');
        
        .font-outfit { font-family: 'Outfit', sans-serif; }
        
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('/images/hero.png');
            background-size: cover;
            background-position: center;
            height: 60vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 1.5rem;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07);
        }

        .btn-premium {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }

        .btn-premium:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        }

        #map {
            border-radius: 1.5rem;
            z-index: 1;
        }
    </style>

    <div class="font-outfit">
        <!-- Hero Section -->
        <div class="hero-section">
            <div class="max-w-4xl px-4">
                <h1 class="text-5xl md:text-6xl font-bold mb-6">AL-MUKARROM</h1>
                <p class="text-xl md:text-2xl mb-8 text-gray-200">Sistem Informasi Pelaporan Kerusakan Jalan Real-Time untuk Masyarakat.</p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="#map-container" class="btn-premium text-white font-semibold py-3 px-8 rounded-full text-lg">
                        Lihat Peta
                    </a>
                    @auth
                        <a href="{{ route('report.create') }}" class="bg-white text-blue-600 hover:bg-gray-100 font-semibold py-3 px-8 rounded-full text-lg transition-all shadow-lg">
                            Laporkan Sekarang
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="bg-white text-blue-600 hover:bg-gray-100 font-semibold py-3 px-8 rounded-full text-lg transition-all shadow-lg">
                            Mulai Berkontribusi
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20 relative z-10 pb-20">
            @if (session('success'))
                <div class="bg-green-500 border-l-4 border-green-700 text-white p-4 rounded-lg shadow-xl mb-8 animate-bounce" role="alert">
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <!-- Map Card -->
            <div id="map-container" class="glass-card p-4 md:p-8 mb-12">
                <div class="flex flex-col md:flex-row justify-between items-center mb-6">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-800">Peta Sebaran Kerusakan</h2>
                        <p class="text-gray-500 mt-1">Data terkini yang telah diverifikasi oleh tim admin.</p>
                    </div>
                    <div class="mt-4 md:mt-0 flex gap-4">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-red-500"></span>
                            <span class="text-sm text-gray-600 font-medium">Berat</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-orange-500"></span>
                            <span class="text-sm text-gray-600 font-medium">Sedang</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-green-500"></span>
                            <span class="text-sm text-gray-600 font-medium">Ringan</span>
                        </div>
                    </div>
                </div>
                
                <div class="overflow-hidden rounded-2xl shadow-inner border border-gray-100">
                    <div id="map" style="height: 600px; width: 100%;"></div>
                </div>
            </div>

            <!-- Features -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="glass-card p-8 text-center hover:scale-105 transition-transform duration-300">
                    <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-800">Pin Point Lokasi</h3>
                    <p class="text-gray-500">Tentukan lokasi kerusakan dengan akurat menggunakan integrasi GPS dan Map.</p>
                </div>
                <div class="glass-card p-8 text-center hover:scale-105 transition-transform duration-300">
                    <div class="w-16 h-16 bg-green-100 text-green-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-800">Bukti Foto</h3>
                    <p class="text-gray-500">Unggah foto kondisi jalan sebagai bukti nyata untuk memudahkan verifikasi admin.</p>
                </div>
                <div class="glass-card p-8 text-center hover:scale-105 transition-transform duration-300">
                    <div class="w-16 h-16 bg-purple-100 text-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-800">Verifikasi Cepat</h3>
                    <p class="text-gray-500">Laporan Anda akan segera diproses dan diverifikasi oleh tim dinas terkait.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var map = L.map('map').setView([-0.789275, 113.921327], 5);

            L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
                subdomains: 'abcd',
                maxZoom: 20
            }).addTo(map);

            var reports = @json($reports);

            reports.forEach(function(report) {
                var markerColor = 'blue';
                if (report.damage_type === 'Ringan') markerColor = 'green';
                else if (report.damage_type === 'Sedang') markerColor = 'orange';
                else if (report.damage_type === 'Berat') markerColor = 'red';

                var customIcon = L.icon({
                    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-' + markerColor + '.png',
                    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                    iconSize: [25, 41],
                    iconAnchor: [12, 41],
                    popupAnchor: [1, -34],
                    shadowSize: [41, 41]
                });

                var popupContent = `
                    <div class="w-64 font-outfit overflow-hidden rounded-lg">
                        <img src="/storage/${report.photo}" alt="Foto Kerusakan" class="w-full h-32 object-cover mb-3">
                        <div class="p-2">
                            <span class="px-2 py-1 text-xs font-bold rounded-full mb-2 inline-block ${
                                report.damage_type === 'Berat' ? 'bg-red-100 text-red-600' : 
                                (report.damage_type === 'Sedang' ? 'bg-orange-100 text-orange-600' : 'bg-green-100 text-green-600')
                            }">${report.damage_type}</span>
                            <p class="text-sm text-gray-700 font-medium mb-1">${report.description}</p>
                            <p class="text-xs text-gray-400">Dilaporkan oleh: ${report.user ? report.user.name : 'Anonim'}</p>
                        </div>
                    </div>
                `;

                L.marker([report.latitude, report.longitude], {icon: customIcon})
                    .addTo(map)
                    .bindPopup(popupContent);
            });
        });
    </script>
</x-app-layout>
