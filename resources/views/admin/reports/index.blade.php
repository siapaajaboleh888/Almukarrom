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
    </style>

    <div class="py-12 font-outfit bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">Manajemen Laporan</h2>
                    <p class="text-gray-500 mt-1">Daftar lengkap laporan kerusakan jalan dari masyarakat.</p>
                </div>
                <div class="flex gap-4">
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-gray-700 font-bold flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Dashboard
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="bg-green-500 text-white p-4 rounded-xl shadow-lg mb-8" role="alert">
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="glass-card overflow-hidden">
                <div class="p-8">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead>
                                <tr class="bg-gray-50/50">
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Info Laporan</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Tipe & Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Deskripsi</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Foto</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($reports as $report)
                                    <tr class="hover:bg-gray-50/30 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-bold text-gray-800">{{ $report->user ? $report->user->name : 'Anonim' }}</div>
                                            <div class="text-xs text-gray-400">{{ $report->created_at->format('d M Y H:i') }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="mb-1">
                                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full uppercase {{ 
                                                    $report->damage_type === 'Berat' ? 'bg-red-100 text-red-600' : 
                                                    ($report->damage_type === 'Sedang' ? 'bg-orange-100 text-orange-600' : 'bg-blue-100 text-blue-600')
                                                }}">
                                                    {{ $report->damage_type }}
                                                </span>
                                            </div>
                                            <div>
                                                @if($report->status == 'pending')
                                                    <span class="text-xs font-bold text-yellow-600 flex items-center gap-1">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-500 animate-pulse"></span>
                                                        Pending
                                                    </span>
                                                @elseif($report->status == 'approved')
                                                    <span class="text-xs font-bold text-green-600 flex items-center gap-1">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                                        Disetujui
                                                    </span>
                                                @else
                                                    <span class="text-xs font-bold text-red-500 flex items-center gap-1">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                                        Ditolak
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-600 max-w-xs truncate" title="{{ $report->description }}">
                                                {{ $report->description }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <a href="{{ asset('storage/' . $report->photo) }}" target="_blank" class="flex items-center gap-2 text-blue-600 hover:text-blue-800 font-bold text-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                Lihat Foto
                                            </a>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold">
                                            @if($report->status == 'pending')
                                                <div class="flex space-x-3">
                                                    <form action="{{ route('admin.reports.approve', $report->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="text-green-600 hover:text-green-800">Setujui</button>
                                                    </form>
                                                    <form action="{{ route('admin.reports.reject', $report->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('Tolak laporan ini?')">Tolak</button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-gray-300">Terverifikasi</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">Belum ada data laporan masuk.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-8">
                        {{ $reports->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
