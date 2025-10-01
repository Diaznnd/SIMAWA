@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('workshop.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Kembali ke Daftar Workshop
            </a>
        </div>

        <!-- Workshop Detail Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column - Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Hero Image/Banner -->
                <div class="bg-gradient-to-br from-purple-900 via-purple-800 to-blue-900 rounded-lg overflow-hidden relative h-80">
                    @if($workshop['cover_image'])
                        <img src="{{ $workshop['cover_image'] }}" alt="{{ $workshop['title'] }}" class="w-full h-full object-cover">
                    @else
                        <!-- Default Generative AI Banner -->
                        <div class="flex items-center justify-center h-full relative">
                            <!-- Circuit pattern background -->
                            <svg class="absolute inset-0 w-full h-full opacity-30" viewBox="0 0 800 400">
                                <!-- Circuit lines -->
                                <defs>
                                    <linearGradient id="circuitGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" style="stop-color:#ec4899;stop-opacity:1" />
                                        <stop offset="50%" style="stop-color:#8b5cf6;stop-opacity:1" />
                                        <stop offset="100%" style="stop-color:#3b82f6;stop-opacity:1" />
                                    </linearGradient>
                                </defs>
                                
                                <!-- Central hub -->
                                <circle cx="400" cy="200" r="60" fill="none" stroke="url(#circuitGradient)" stroke-width="2"/>
                                
                                <!-- Radiating lines -->
                                <g stroke="url(#circuitGradient)" stroke-width="2" fill="none">
                                    <path d="M460,200 L600,150 M580,130 L600,110 M580,130 L620,130"/>
                                    <path d="M460,200 L580,280 M560,300 L580,320 M560,300 L580,280"/>
                                    <path d="M340,200 L200,150 M220,130 L200,110 M220,130 L180,130"/>
                                    <path d="M340,200 L220,280 M240,300 L220,320 M240,300 L220,280"/>
                                    <path d="M400,140 L400,50 M420,70 L440,50 M420,70 L400,50"/>
                                    <path d="M400,260 L400,350 M420,330 L440,350 M420,330 L400,350"/>
                                    <path d="M460,160 L550,80 M530,100 L550,80 M530,100 L570,100"/>
                                    <path d="M340,240 L250,320 M270,300 L250,320 M270,300 L230,300"/>
                                </g>
                                
                                <!-- Circuit nodes -->
                                <g fill="url(#circuitGradient)">
                                    <circle cx="600" cy="110" r="4"/>
                                    <circle cx="580" cy="320" r="4"/>
                                    <circle cx="200" cy="110" r="4"/>
                                    <circle cx="220" cy="320" r="4"/>
                                    <circle cx="440" cy="50" r="4"/>
                                    <circle cx="440" cy="350" r="4"/>
                                    <circle cx="550" cy="80" r="4"/>
                                    <circle cx="250" cy="320" r="4"/>
                                </g>
                            </svg>
                            
                            <!-- Main text -->
                            <div class="text-center z-10">
                                <h1 class="text-4xl font-bold text-white mb-2">Generative AI</h1>
                                <div class="text-white/80 text-lg">{{ $workshop['title'] }}</div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Workshop Description -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Deskripsi Workshop</h2>
                    <div class="text-gray-700 leading-relaxed">
                        @if($workshop['description'])
                            <p>{{ $workshop['description'] }}</p>
                        @else
                            <p>Workshop ini dirancang untuk memberikan pemahaman dasar mengenai Generative AI, termasuk konsep, teknologi di baliknya, serta aplikasinya dalam berbagai bidang. Peserta akan mendapatkan teori sekaligus praktik untuk mengembangkan ide kreatif menggunakan AI.</p>
                        @endif
                    </div>
                </div>

                <!-- Materials Section -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Materi yang Akan Dipelajari</h2>
                    <div class="space-y-4">
                        @php
                            $materials = $workshop['materials'] ?? [
                                'Konsep Dasar Generative AI dan Sejarahnya',
                                'Berbagai Model Generative AI (GANs, VAEs, Transformers)',
                                'Aplikasi Generative AI dalam Industri Kreatif dan Teknologi',
                                'Praktik Membuat Konten dengan Tools AI (Contoh: ChatGPT, Midjourney)',
                                'Etika dan Tantangan dalam Pengembangan Generative AI'
                            ];
                        @endphp
                        
                        @foreach($materials as $index => $material)
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0 w-6 h-6 bg-green-500 rounded-full flex items-center justify-center mt-0.5">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <p class="text-gray-700 flex-1">{{ $material }}</p>
                        </div>
                        @endforeach
                    </div>

                    <!-- Participant List Button -->
                    <div class="mt-8">
                        <a href="{{ route('workshop.participants', $workshop['id'] ?? 1) }}" 
                           class="inline-flex items-center px-6 py-3 bg-green-100 hover:bg-green-200 text-green-800 rounded-lg font-medium transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Lihat Daftar Peserta
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Column - Event Details -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm p-6 sticky top-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Detail Event</h3>
                    
                    <div class="space-y-4">
                        <!-- Judul Workshop -->
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-green-500 rounded-full mt-2 flex-shrink-0"></div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Judul Workshop</p>
                                <p class="text-gray-900 font-medium">{{ $workshop['title'] ?? 'Pengenalan Generative AI' }}</p>
                            </div>
                        </div>

                        <!-- Pemateri -->
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-green-500 rounded-full mt-2 flex-shrink-0"></div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Pemateri</p>
                                <p class="text-gray-900">{{ $workshop['speaker'] ?? 'Hasdi Putra, M.T - Dosen Sistem Informasi Universitas Andalas' }}</p>
                            </div>
                        </div>

                        <!-- Tanggal -->
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-green-500 rounded-full mt-2 flex-shrink-0"></div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Tanggal</p>
                                <p class="text-gray-900">{{ $workshop['date'] ?? 'Sabtu, 20 September 2025' }}</p>
                            </div>
                        </div>

                        <!-- Waktu -->
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-green-500 rounded-full mt-2 flex-shrink-0"></div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Waktu</p>
                                <p class="text-gray-900">{{ $workshop['time'] ?? '09:00 - 12:00 WIB' }}</p>
                            </div>
                        </div>

                        <!-- Lokasi -->
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-green-500 rounded-full mt-2 flex-shrink-0"></div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Lokasi</p>
                                <p class="text-gray-900">{{ $workshop['location'] ?? 'Lantai 5 Aula Perpustakaan UNAND' }}</p>
                            </div>
                        </div>

                        <!-- Kuota -->
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-green-500 rounded-full mt-2 flex-shrink-0"></div>
                            <div class="w-full">
                                <p class="text-sm font-medium text-gray-500">Kuota Tersedia</p>
                                <p class="text-gray-900 mb-2">{{ $workshop['current_participants'] ?? 80 }}/{{ $workshop['max_participants'] ?? 100 }} Peserta</p>
                                
                                <!-- Progress Bar -->
                                @php
                                    $currentParticipants = $workshop['current_participants'] ?? 80;
                                    $maxParticipants = $workshop['max_participants'] ?? 100;
                                    $percentage = ($currentParticipants / $maxParticipants) * 100;
                                @endphp
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-yellow-400 to-orange-500 h-3 rounded-full transition-all duration-300" 
                                         style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-8 space-y-3">
                        <a href="{{ route('workshop.edit', $workshop['id'] ?? 1) }}" 
                           class="w-full bg-yellow-500 hover:bg-yellow-600 text-white py-3 px-4 rounded-lg font-medium text-center inline-block transition-colors">
                            EDIT
                        </a>
                        <button onclick="cancelWorkshop()" 
                                class="w-full bg-red-500 hover:bg-red-600 text-white py-3 px-4 rounded-lg font-medium transition-colors">
                            BATALKAN
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Cancel Workshop -->
<div id="cancelModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-md mx-4">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Konfirmasi Pembatalan</h3>
        <p class="text-gray-600 mb-6">Apakah Anda yakin ingin membatalkan workshop ini? Tindakan ini tidak dapat dibatalkan.</p>
        <div class="flex space-x-3">
            <button onclick="closeModal()" 
                    class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded-lg font-medium">
                Batal
            </button>
            <form action="{{ route('workshop.destroy', $workshop['id'] ?? 1) }}" method="POST" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="w-full bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded-lg font-medium">
                    Ya, Batalkan
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function cancelWorkshop() {
    document.getElementById('cancelModal').classList.remove('hidden');
    document.getElementById('cancelModal').classList.add('flex');
}

function closeModal() {
    document.getElementById('cancelModal').classList.add('hidden');
    document.getElementById('cancelModal').classList.remove('flex');
}

// Close modal when clicking outside
document.getElementById('cancelModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});
</script>
@endsection