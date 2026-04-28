<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap');
        .font-outfit { font-family: 'Outfit', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 1.5rem;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
        }
        .stat-card {
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>

    <div class="py-12 font-outfit bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-800">Ringkasan Statistik</h2>
                <p class="text-gray-500 mt-1">Pantau performa pelaporan dan status verifikasi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <!-- Statistics Cards -->
                <div class="glass-card stat-card p-6 border-l-4 border-blue-500">
                    <div class="text-sm font-bold text-blue-500 uppercase tracking-wider mb-1">Total Laporan</div>
                    <div class="text-4xl font-bold text-gray-900">{{ $stats['total'] }}</div>
                </div>
                <div class="glass-card stat-card p-6 border-l-4 border-yellow-500">
                    <div class="text-sm font-bold text-yellow-500 uppercase tracking-wider mb-1">Pending</div>
                    <div class="text-4xl font-bold text-gray-900">{{ $stats['pending'] }}</div>
                </div>
                <div class="glass-card stat-card p-6 border-l-4 border-green-500">
                    <div class="text-sm font-bold text-green-500 uppercase tracking-wider mb-1">Disetujui</div>
                    <div class="text-4xl font-bold text-gray-900">{{ $stats['approved'] }}</div>
                </div>
                <div class="glass-card stat-card p-6 border-l-4 border-red-500">
                    <div class="text-sm font-bold text-red-500 uppercase tracking-wider mb-1">Ditolak</div>
                    <div class="text-4xl font-bold text-gray-900">{{ $stats['rejected'] }}</div>
                </div>
            </div>

            <!-- Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <div class="glass-card p-8">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">Status Laporan</h3>
                    <div style="height: 300px;">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
                <div class="glass-card p-8">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">Tipe Kerusakan</h3>
                    <div style="height: 300px;">
                        <canvas id="typeChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Latest Pending Reports Table -->
            <div class="glass-card overflow-hidden">
                <div class="p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold text-gray-800">Laporan Menunggu Verifikasi</h3>
                        <a href="{{ route('admin.reports') }}" class="text-blue-600 hover:text-blue-800 font-bold flex items-center gap-1 transition-all">
                            Lihat Semua
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead>
                                <tr class="bg-gray-50/50">
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Pelapor</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Tipe</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($recent_reports as $report)
                                    <tr class="hover:bg-gray-50/30 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $report->created_at->format('d M Y H:i') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-800">{{ $report->user ? $report->user->name : 'Anonim' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-3 py-1 text-xs font-bold rounded-full {{ 
                                                $report->damage_type === 'Berat' ? 'bg-red-100 text-red-600' : 
                                                ($report->damage_type === 'Sedang' ? 'bg-orange-100 text-orange-600' : 'bg-blue-100 text-blue-600')
                                            }}">
                                                {{ $report->damage_type }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold">
                                            <div class="flex space-x-3">
                                                <form action="{{ route('admin.reports.approve', $report->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="text-green-600 hover:text-green-800 transition-colors">Setujui</button>
                                                </form>
                                                <form action="{{ route('admin.reports.reject', $report->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="text-red-500 hover:text-red-700 transition-colors" onclick="return confirm('Tolak laporan ini?')">Tolak</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-12 text-center text-gray-400 italic">Tidak ada laporan pending saat ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Status Chart
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Pending', 'Disetujui', 'Ditolak'],
                    datasets: [{
                        data: [
                            {{ $stats['pending'] }}, 
                            {{ $stats['approved'] }}, 
                            {{ $stats['rejected'] }}
                        ],
                        backgroundColor: ['#F59E0B', '#10B981', '#EF4444'],
                        borderWidth: 0,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { usePointStyle: true, font: { family: 'Outfit', size: 12 } } }
                    },
                    cutout: '70%'
                }
            });

            // Type Chart
            const typeCtx = document.getElementById('typeChart').getContext('2d');
            new Chart(typeCtx, {
                type: 'bar',
                data: {
                    labels: ['Ringan', 'Sedang', 'Berat'],
                    datasets: [{
                        label: 'Jumlah Laporan',
                        data: [
                            {{ $reports_by_type['Ringan'] ?? 0 }},
                            {{ $reports_by_type['Sedang'] ?? 0 }},
                            {{ $reports_by_type['Berat'] ?? 0 }}
                        ],
                        backgroundColor: ['#3B82F6', '#F59E0B', '#EF4444'],
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1, font: { family: 'Outfit' } }, grid: { display: false } },
                        x: { grid: { display: false }, ticks: { font: { family: 'Outfit' } } }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        });
    </script>
</x-app-layout>
