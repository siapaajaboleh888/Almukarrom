<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap');
        .font-outfit { font-family: 'Outfit', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 1.5rem;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
        }
        .input-premium {
            border: 1px solid #e5e7eb;
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        .input-premium:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
            outline: none;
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
    </style>

    <div class="py-12 font-outfit bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">Buat Laporan Baru</h2>
                    <p class="text-gray-500 mt-1">Lengkapi form di bawah untuk melaporkan kerusakan jalan.</p>
                </div>
                <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800 font-semibold flex items-center gap-2 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali
                </a>
            </div>

            <div class="glass-card overflow-hidden">
                <div class="p-8">
                    <form action="{{ route('report.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                        @csrf

                        <!-- Peta Lokasi -->
                        <div class="space-y-4">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <label class="text-lg font-bold text-gray-800">Lokasi Kerusakan</label>
                            </div>
                            
                            <div class="relative">
                                <div id="map" style="height: 400px; width: 100%;" class="rounded-2xl border border-gray-200 shadow-inner z-0"></div>
                                <div class="absolute bottom-4 left-4 right-4 grid grid-cols-2 gap-4 z-10">
                                    <div class="bg-white/90 backdrop-blur p-3 rounded-xl border border-gray-100 shadow-lg">
                                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Latitude</label>
                                        <input type="text" name="latitude" id="latitude" readonly required class="w-full text-sm font-semibold text-gray-700 bg-transparent border-none p-0 focus:ring-0">
                                    </div>
                                    <div class="bg-white/90 backdrop-blur p-3 rounded-xl border border-gray-100 shadow-lg">
                                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Longitude</label>
                                        <input type="text" name="longitude" id="longitude" readonly required class="w-full text-sm font-semibold text-gray-700 bg-transparent border-none p-0 focus:ring-0">
                                    </div>
                                </div>
                            </div>
                            <p class="text-sm text-gray-400 flex items-center gap-1 italic">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Klik pada peta atau geser marker untuk menentukan lokasi yang tepat.
                            </p>
                        </div>

                        <hr class="border-gray-100">

                        <!-- Detail Kerusakan -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-4">
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="w-8 h-8 bg-orange-100 text-orange-600 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    </div>
                                    <label for="damage_type" class="text-lg font-bold text-gray-800">Tingkat Kerusakan</label>
                                </div>
                                <select name="damage_type" id="damage_type" required class="w-full input-premium appearance-none bg-white">
                                    <option value="Ringan">Ringan (Lubang kecil, retak)</option>
                                    <option value="Sedang">Sedang (Lubang sedang, bergelombang)</option>
                                    <option value="Berat">Berat (Lubang besar, jalan terputus)</option>
                                </select>
                            </div>

                            <div class="space-y-4">
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="w-8 h-8 bg-green-100 text-green-600 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </div>
                                    <label for="photo" class="text-lg font-bold text-gray-800">Foto Bukti</label>
                                </div>
                                <input type="file" name="photo" id="photo" accept="image/*" required class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            </div>
                        </div>

                        <div class="space-y-4">
                            <label for="description" class="text-lg font-bold text-gray-800 block">Deskripsi Kondisi</label>
                            <textarea name="description" id="description" rows="4" required class="w-full input-premium" placeholder="Ceritakan detail kondisi jalan di lokasi tersebut..."></textarea>
                        </div>

                        <div class="pt-6">
                            <button type="submit" class="w-full btn-premium text-white font-bold py-4 px-8 rounded-2xl text-lg">
                                Kirim Laporan Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var map = L.map('map').setView([-0.789275, 113.921327], 5);

            L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; OpenStreetMap contributors &copy; CARTO'
            }).addTo(map);

            var marker;

            if ("geolocation" in navigator) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var lat = position.coords.latitude;
                    var lng = position.coords.longitude;
                    map.setView([lat, lng], 15);
                    marker = L.marker([lat, lng], {draggable: true}).addTo(map);
                    updateInputs(lat, lng);
                    marker.on('dragend', function(e) {
                        var pos = marker.getLatLng();
                        updateInputs(pos.lat, pos.lng);
                    });
                });
            }

            map.on('click', function(e) {
                if (marker) {
                    marker.setLatLng(e.latlng);
                } else {
                    marker = L.marker(e.latlng, {draggable: true}).addTo(map);
                    marker.on('dragend', function(e) {
                        var pos = marker.getLatLng();
                        updateInputs(pos.lat, pos.lng);
                    });
                }
                updateInputs(e.latlng.lat, e.latlng.lng);
            });

            function updateInputs(lat, lng) {
                document.getElementById('latitude').value = lat.toFixed(7);
                document.getElementById('longitude').value = lng.toFixed(7);
            }
        });
    </script>
</x-app-layout>
