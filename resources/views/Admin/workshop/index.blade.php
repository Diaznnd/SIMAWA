@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Add Workshop Button -->
        <div class="mb-6">
            <a href="{{ route('workshop.create') }}" class="bg-[#22C995] hover:bg-[#08AA5C] text-white px-6 py-3 rounded-lg text-sm font-medium items-center inline-flex">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Workshop
            </a>
        </div>

        <!-- Search Bar -->
        <div class=" rounded-lg p-3 mb-2">
            <div class="relative max-w-md ml-auto">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" 
                       class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Cari Workshop Disini"
                       id="searchWorkshop">
            </div>
        </div>

        <!-- Workshop Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($workshops as $workshop)
            <div class="bg-white rounded-lg shadow-sm border overflow-hidden hover:shadow-md transition-shadow">
                <!-- Workshop Image/Thumbnail -->
                <div class="h-48 bg-cover bg-center relative" 
                     style="background-image: url('{{ $workshop['image'] ?? 'https://via.placeholder.com/300x200/e2e8f0/64748b?text=Workshop' }}');">
                    @if($workshop['image'])
                        <img src="{{ $workshop['image'] }}" alt="{{ $workshop['title'] }}" class="w-full h-full object-cover">
                    @else
                        <!-- Default placeholder based on type -->
                        @php
                            if(str_contains($workshop['title'], 'Generative AI')) {
                                $gradient = 'from-purple-900 to-blue-900';
                            } elseif(str_contains($workshop['title'], 'Visualisasi')) {
                                $gradient = 'from-blue-500 to-cyan-400';
                            } else {
                                $gradient = 'from-gray-400 to-gray-600';
                            }
                        @endphp
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br {{ $gradient }}">
                            @if(str_contains($workshop['title'], 'Generative AI'))
                                <div class="text-white text-center">
                                    <div class="text-2xl font-bold mb-2">Generative AI</div>
                                    <div class="w-16 h-16 mx-auto bg-white/20 rounded-full flex items-center justify-center">
                                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                        </svg>
                                    </div>
                                </div>
                            @elseif(str_contains($workshop['title'], 'Outlook'))
                                <div class="text-white text-center">
                                    <svg class="w-16 h-16 mx-auto mb-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M7 4V2C7 1.45 7.45 1 8 1H16C16.55 1 17 1.45 17 2V4H20C20.55 4 21 4.45 21 5S20.55 6 20 6H19V19C19 20.1 18.1 21 17 21H7C5.9 21 5 20.1 5 19V6H4C3.45 6 3 5.55 3 5S3.45 4 4 4H7ZM9 3V4H15V3H9ZM7 6V19H17V6H7Z"/>
                                    </svg>
                                    <div class="text-sm">Microsoft Outlook</div>
                                </div>
                            @else
                                <div class="text-white text-center">
                                    <svg class="w-16 h-16 mx-auto mb-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M3 3V21H21V3H3ZM19 19H5V5H19V19ZM7 7H17V9H7V7ZM7 11H17V13H7V11ZM7 15H14V17H7V15Z"/>
                                    </svg>
                                    <div class="text-sm">Workshop</div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
                
                <!-- Workshop Info -->
                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 text-sm mb-2 line-clamp-2">
                        {{ $workshop['title'] }}
                    </h3>
                    
                    <!-- Schedule -->
                    <div class="flex items-center text-xs text-gray-600 mb-2">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span>{{ $workshop['time'] }}</span>
                    </div>
                    
                    <!-- Date -->
                    <div class="flex items-center text-xs text-gray-600 mb-2">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>{{ $workshop['date'] }}</span>
                    </div>
                    
                    <!-- Location -->
                    <div class="flex items-center text-xs text-gray-600 mb-3">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>{{ $workshop['location'] }}</span>
                    </div>
                    
                    <!-- Action Link -->
                    <div class="text-right">
                        <a href="{{ route('workshop.detail', $workshop['id']) }}" class="text-blue-600 hover:text-blue-800 text-xs font-medium">
                            Lihat selengkapnya →
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination if needed -->
        @if(count($workshops) >= 12)
        <div class="mt-8 flex justify-center">
            <nav class="flex items-center space-x-2">
                <button class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700">Previous</button>
                <button class="px-3 py-2 text-sm bg-blue-600 text-white rounded">1</button>
                <button class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700">2</button>
                <button class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700">3</button>
                <button class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700">Next</button>
            </nav>
        </div>
        @endif
    </div>
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchWorkshop');
    const workshopCards = document.querySelectorAll('.grid > div');

    searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        
        workshopCards.forEach(card => {
            const title = card.querySelector('h3').textContent.toLowerCase();
            const location = card.querySelector('.flex:last-of-type span').textContent.toLowerCase();
            
            if (title.includes(searchTerm) || location.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
});
</script>
@endsection